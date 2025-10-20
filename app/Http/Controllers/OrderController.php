<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $Orders = Order::all();
        return view('admin.tables.order', compact('Orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'address_id' => 'required|integer',
            'quantity' => 'required|integer',
            'total_amount' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);
        Order::create($validated);
        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'address_id' => 'required|integer',
            'quantity' => 'required|integer',
            'total_amount' => 'required|numeric',
            'status' => 'required|string|max:50',
        ]);
        $order->update($validated);
        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }

    public function show(Order $order)
    {
        // Eager load relations for the details view
        $order->load('items.product', 'items.variant', 'address', 'user');
        return view('store.pages.order_show', compact('order'));
    }

    //store

    public function placeorder(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('store.cart')->with('error', 'You must be logged in to place an order.');
        }

        // Load cart items
        $cartItems = Cart::where('user_id', $user->id)->with('product', 'variant')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('store.cart')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'address_id' => 'required|integer',
            'coupon_code' => 'nullable|string',
            'payment_method' => 'nullable|string'
        ]);

        $subtotal = 0;
        $totalQuantity = 0;
        foreach ($cartItems as $item) {
            $price = $item->product->discounted_price ?? $item->product->original_price;
            $subtotal += $price * $item->quantity;
            $totalQuantity += $item->quantity;
        }

        $discount = 0;
        $isCouponApplied = false;
        $couponCode = $request->input('coupon_code');

        if ($couponCode) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if (!$coupon || !$coupon->is_active) {
                return redirect()->back()->with('error', 'Invalid or inactive coupon code.');
            }
            // expiry check
            if (strtotime($coupon->expiry_date) < time()) {
                return redirect()->back()->with('error', 'Coupon has expired.');
            }

            // One-time use check: project doesn't have coupon_user table, so check past orders
            $used = Order::where('user_id', $user->id)
                ->where('coupon_code', $couponCode)
                ->exists();
            if ($used) {
                return redirect()->back()->with('error', 'You have already used this coupon code.');
            }

            // Apply coupon based on type (assume type->type is 'percentage' or 'fixed')
            $type = optional($coupon->type)->type ?? null;
            if ($type === 'percentage') {
                $discount = ($subtotal * floatval($coupon->value)) / 100.0;
            } else {
                // fixed amount
                $discount = floatval($coupon->value);
            }
            $isCouponApplied = true;
        }

        $shipping = 10; // default flat shipping; could be configurable
        $totalAmount = max(0, $subtotal - $discount) + $shipping;

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'address_id' => $request->input('address_id'),
            'order_number' => strtoupper(uniqid('ORD')),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'is_coupon_applied' => $isCouponApplied,
            'coupon_code' => $isCouponApplied ? $couponCode : null,
            'payment_status' => 'pending',
            'order_status' => 'processing'
        ]);

        // Create order items and decrement stock if variant exists
        foreach ($cartItems as $item) {
            $price = $item->product->discounted_price ?? $item->product->original_price;
            $totalPrice = $price * $item->quantity;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                'quantity' => $item->quantity,
                'price' => $price,
                'total_price' => $totalPrice
            ]);

            // decrement variant stock if model available
            if ($item->variant) {
                try {
                    $variant = ProductVariant::find($item->variant_id);
                    if ($variant && is_numeric($variant->stock_quantity)) {
                        $variant->stock_quantity = max(0, $variant->stock_quantity - $item->quantity);
                        $variant->save();
                    }
                } catch (\Exception $e) {
                    // log and continue
                    \Log::warning('Failed to update variant stock: '.$e->getMessage());
                }
            }
        }

        // Clear cart
        Cart::where('user_id', $user->id)->delete();

        return redirect()->route('store.index')->with('success', 'Order placed successfully! Order #: '.$order->order_number);
    }

    //strore

    public function myorders()
    {
        $user = auth()->user();
        if (!$user) {
            // Instead of redirecting, pass empty orders collection
            $orders = collect([]);
            return view('store.pages.orders', compact('orders'));
        }

        // Eager load items and their product/variant relations
        $orders = Order::where('user_id', $user->id)
            ->with('items.product', 'items.variant', 'address')
            ->get();

        // Return the blade we added at resources/views/store/pages/orders.blade.php
        return view('store.pages.orders', compact('orders'));
    }

    /**
     * Download invoice for an order
     * 
     * @param \App\Models\Order $order
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function downloadInvoice(Order $order)
    {
        // Check if the order belongs to the authenticated user
        if (auth()->id() !== $order->user_id) {
            return redirect()->route('store.myorders')->with('error', 'You do not have permission to access this invoice');
        }

        // Load all related data for the invoice
        $order->load('items.product', 'items.variant', 'address', 'user');
        
        // For now, we'll use a simple HTML invoice that browsers can print
        // In production, you'd want to use a PDF library like DomPDF
        
        $view = view('store.pages.invoice', compact('order'))->render();
        
        $headers = [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'inline; filename="invoice-' . $order->order_number . '.html"',
        ];
        
        return response($view, 200, $headers);
    }
}
