<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\ProductVariant;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\TransactionLog;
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
        // If only order_status is being updated (from inline dropdown)
        if ($request->has('order_status') && count($request->all()) === 3) { // order_status, _token, _method
            $request->validate([
                'order_status' => 'required|string|in:placed,packed,shipped,delivered,cancelled,processing'
            ]);
            $order->order_status = $request->order_status;
            $order->save();
            return redirect()->back()->with('success', 'Order status updated successfully!');
        }

        // Otherwise, full update (from modal)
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

    public function payment(Order $order)
    {
        // Check if order belongs to user and is pending payment
        if ($order->user_id !== auth()->id() || $order->payment_status !== 'pending') {
            return redirect()->route('store.myorders')->with('error', 'Invalid payment request.');
        }

        // Load transaction
        $transaction = $order->transactions()->first();
        if (!$transaction) {
            return redirect()->route('store.myorders')->with('error', 'No transaction found.');
        }

        return view('store.pages.payment', compact('order', 'transaction'));
    }

    public function paymentCallback(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'order_id' => 'required|integer'
        ]);

        $order = Order::find($request->order_id);
        if (!$order || $order->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Invalid order']);
        }

        $transaction = $order->transactions()->first();
        if (!$transaction) {
            return response()->json(['success' => false, 'message' => 'No transaction found']);
        }

        // Verify payment
        $api = new \Razorpay\Api\Api(config('services.razorpay.key'), config('services.razorpay.secret'));
        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];
            $api->utility->verifyPaymentSignature($attributes);

            // Payment successful
            $transaction->update([
                'status' => 'completed',
                'ref_id' => $request->razorpay_payment_id
            ]);

            $order->update(['payment_status' => 'paid']);

            // Log
            TransactionLog::create([
                'transaction_id' => $transaction->id,
                'action' => 'paid',
                'details' => 'Payment completed via Razorpay'
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            // Payment failed
            $transaction->update(['status' => 'failed']);

            TransactionLog::create([
                'transaction_id' => $transaction->id,
                'action' => 'failed',
                'details' => 'Payment failed: ' . $e->getMessage()
            ]);

            return response()->json(['success' => false, 'message' => 'Payment verification failed']);
        }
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
            'payment_method_id' => 'required|integer|exists:payment_methods,id'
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
        
        // Check if a coupon was previously validated via the apply-coupon route
        // and stored in the session
        if (session('coupon_code') && (session('discount_amount') || session('coupon_discount'))) {
            $couponCode = session('coupon_code');
            $discount = session('discount_amount') ?? session('coupon_discount');
            $isCouponApplied = true;
        } 
        // If no session coupon but a coupon_code was provided in the form
        elseif ($couponCode) {
            // Load coupon with its type relationship
            $coupon = Coupon::with('type')->where('code', $couponCode)->first();
            
            // Validate coupon existence and active status
            if (!$coupon) {
                return redirect()->back()->with('error', 'Invalid coupon code.')->withInput();
            }
            
            // Coupon found
            
            if (!$coupon->is_active) {
                return redirect()->back()->with('error', 'This coupon is not active.')->withInput();
            }
            
            // Expiry date check
            if (now()->greaterThan($coupon->expiry_date)) {
                return redirect()->back()->with('error', 'This coupon has expired.')->withInput();
            }

            // One-time use check: verify user hasn't used this coupon before
            $used = Order::where('user_id', $user->id)
                ->where('coupon_code', $couponCode)
                ->where('is_coupon_applied', true)
                ->exists();
                
            if ($used) {
                return redirect()->back()->with('error', 'You have already used this coupon.')->withInput();
            }
            
            // Minimum purchase check (optional - implement if needed)
            // if ($subtotal < $coupon->minimum_purchase) {
            //     return redirect()->back()->with('error', 'Your order total does not meet the minimum purchase amount for this coupon.');
            // }

            // Apply coupon discount based on its type
            if ($coupon->type && $coupon->type->type === 'percentage') {
                // For percentage type: calculate percentage of subtotal
                $discountAmount = ($subtotal * floatval($coupon->value)) / 100.0;
                
                // Optional: Cap maximum discount amount if needed
                // $maxDiscount = 1000; // Example max discount
                // $discount = min($discountAmount, $maxDiscount);
                $discount = $discountAmount;
                
            } else {
                // For fixed amount: just use the value directly
                // Ensure discount doesn't exceed the subtotal
                $discount = min(floatval($coupon->value), $subtotal);
            }
            
            $isCouponApplied = true;
            // Save coupon details for display in checkout
            session()->flash('coupon_success', 'Coupon applied: ' . $coupon->code . ' - ' . 
                ($coupon->type->type === 'percentage' ? $coupon->value.'%' : '₹'.$coupon->value) . ' discount');
        }

        $shipping = 10; // default flat shipping; could be configurable
        $totalAmount = max(0, $subtotal - $discount) + $shipping;

        // Create order
        $orderData = [
            'user_id' => $user->id,
            'address_id' => $request->input('address_id'),
            'order_number' => strtoupper(uniqid('ORD')),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'is_coupon_applied' => $isCouponApplied,
            'coupon_code' => $isCouponApplied ? $couponCode : null,
            'payment_status' => 'pending',
            'order_status' => 'processing',
            'payment_method_id' => $request->input('payment_method_id')
        ];
        
        $order = Order::create($orderData);
        
        // Create transaction
        $paymentMethod = PaymentMethod::find($request->input('payment_method_id'));
        $transactionData = [
            'order_id' => $order->id,
            'payment_method_id' => $request->input('payment_method_id'),
            'amount' => $totalAmount,
            'status' => 'pending',
            'ref_id' => null
        ];

        if ($paymentMethod->name === 'Razorpay') {
            // Create Razorpay order
            $api = new \Razorpay\Api\Api(config('services.razorpay.key'), config('services.razorpay.secret'));
            $razorpayOrder = $api->order->create([
                'receipt' => $order->order_number,
                'amount' => $totalAmount * 100, // in paise
                'currency' => 'INR'
            ]);
            $transactionData['ref_id'] = $razorpayOrder->id;
        }

        $transaction = Transaction::create($transactionData);

        // Log transaction creation
        TransactionLog::create([
            'transaction_id' => $transaction->id,
            'action' => 'created',
            'details' => 'Order placed with ' . $paymentMethod->name
        ]);

        // Clear coupon session data after order is created
        session()->forget([
            'coupon_code', 
            'discount_amount', 
            'coupon_success',
            'coupon_discount',
            'coupon_description'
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

        // If Razorpay, redirect to payment page
        if ($paymentMethod->name === 'Razorpay') {
            return redirect()->route('store.payment', $order->id)->with('success', 'Order placed successfully! Please complete the payment.');
        }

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
     * Validate and apply a coupon code
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string|max:50'
        ]);
        
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to use coupons.');
        }
        
        $couponCode = $request->input('coupon_code');
        
        // Load coupon with its type relationship
        $coupon = Coupon::with('type')->where('code', $couponCode)->first();
        
        if (!$coupon) {
            return redirect()->back()->with('coupon_error', 'Invalid coupon code.');
        }
        
        if (!$coupon->is_active) {
            return redirect()->back()->with('coupon_error', 'This coupon is not active.');
        }
        
        // Expiry date check
        if (now()->greaterThan($coupon->expiry_date)) {
            return redirect()->back()->with('coupon_error', 'This coupon has expired.');
        }

        // One-time use check
        $used = Order::where('user_id', $user->id)
            ->where('coupon_code', $couponCode)
            ->where('is_coupon_applied', true)
            ->exists();
            
        if ($used) {
            return redirect()->back()->with('coupon_error', 'You have already used this coupon.');
        }
        
        // Load cart items to calculate discount
        $cartItems = Cart::where('user_id', $user->id)->with('product', 'variant')->get();
        $subtotal = 0;
        
        foreach ($cartItems as $item) {
            $price = $item->product->discounted_price ?? $item->product->original_price;
            $subtotal += $price * $item->quantity;
        }
        
        // Calculate discount based on coupon type
        $discount = 0;
        $discountDescription = '';
        
        if ($coupon->type && $coupon->type->type === 'percentage') {
            $discount = ($subtotal * floatval($coupon->value)) / 100.0;
            $discountDescription = $coupon->value . '% off';
        } else {
            $discount = min(floatval($coupon->value), $subtotal);
            $discountDescription = '$' . $coupon->value . ' off';
        }
        
        // Store in session for the checkout page
        session()->flash('coupon_success', 'Coupon applied: ' . $coupon->code . ' - ' . $discountDescription);
        session()->flash('coupon_code', $coupon->code);
        session()->flash('discount_amount', $discount);
        
        return redirect()->back()->with('success', 'Coupon applied successfully!');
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
        if (auth()->id() !== $order->user_id && auth()->user()->role_id !== 1) {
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
