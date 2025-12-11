<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\If_;

class CartController extends Controller
{
    //Admin
    public function index()
    {
        $Carts = Cart::all();
        return view('admin.tables.cart', compact('Carts'));
    }

    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'product_id' => 'required|integer',
            'quantity' => 'required|integer',
        ]);
        $cart->update($validated);
        return redirect()->route('carts.index')->with('success', 'Cart updated successfully!');
    }



    public function show(Cart $cart)
    {
        return response()->json($cart);
    }
    public function userCart()
    {
        $user = auth()->user();
        if ($user === null) {
            // Instead of redirecting, pass empty cart items collection
            $cartItems = collect([]);
            return view('store.pages.cart', compact('cartItems'));
        }
        $cartItems = Cart::where('user_id', $user->id)->with('product', 'variant')->get();
        return view('store.pages.cart', compact('cartItems'));
    }

    /**
     * Show checkout page with current user's cart items.
     */
    public function checkout()
    {
        $user = auth()->user();
        $cartItems = Cart::where('user_id', $user->id)->with('product', 'variant')->get();
        $address = Address::where('user_id', $user->id)->first();
        $paymentMethods = PaymentMethod::all();
        
        // Pass any existing coupon information to the checkout page
        $data = [
            'cartItems' => $cartItems,
            'address' => $address,
            'paymentMethods' => $paymentMethods
        ];
        
        return view('store.pages.checkout', $data);
    }

    //store

    public function addtoCart(Request $request)
    {
        \Log::info('Cart add request received', [
            'request_data' => $request->all(),
            'user_id' => auth()->id()
        ]);

        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to add items to cart.');
        }

        $validated = $request->validate([
            'product_id' => 'required|integer',
            'variant_id' => 'required|integer',
            'quantity' => 'required|integer',
        ]);
        $validated['user_id'] = auth()->id();

        $cart = Cart::create($validated);

        \Log::info('Cart created', [
            'cart' => $cart->toArray(),
            'response' => [
                'redirect' => route('carts.index'),
                'message' => 'Cart created successfully!'
            ]
        ]);

        return redirect()->back()->with('success','Cart created successfully!');
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->back()->with('success', 'Cart deleted successfully!');
    }

    /**
     * Apply coupon to cart
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function applyCoupon(Request $request)
    {
        // Check if we're removing a coupon
        if ($request->has('remove_coupon')) {
            session()->forget(['coupon_code', 'coupon_discount', 'coupon_description', 'discount_amount']);
            return redirect()->back()->with('success', 'Coupon removed successfully!');
        }
        
        $request->validate([
            'coupon_code' => 'required|string|max:50'
        ]);
        
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to use coupons.');
        }
        
        $couponCode = $request->input('coupon_code');
        
        // Load coupon with its type relationship
        $coupon = \App\Models\Coupon::with('type')->where('code', $couponCode)->first();
        
        if (!$coupon) {
            return redirect()->back()->with('error', 'Invalid coupon code.');
        }
        
        if (!$coupon->is_active) {
            return redirect()->back()->with('error', 'This coupon is not active.');
        }
        
        // Expiry date check
        if (now()->greaterThan($coupon->expiry_date)) {
            return redirect()->back()->with('error', 'This coupon has expired.');
        }

        // One-time use check
        $used = \App\Models\Order::where('user_id', $user->id)
            ->where('coupon_code', $couponCode)
            ->where('is_coupon_applied', true)
            ->exists();
            
        if ($used) {
            return redirect()->back()->with('error', 'You have already used this coupon.');
        }
        
        // Load cart items to calculate discount
        $cartItems = Cart::where('user_id', $user->id)->with('product', 'variant')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty. Add items before applying a coupon.');
        }
        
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
            $discountDescription = $coupon->value . '% off (₹' . number_format($discount, 2) . ')';
        } else {
            $discount = min(floatval($coupon->value), $subtotal);
            $discountDescription = '₹' . number_format($coupon->value, 2) . ' off';
        }
        
        // Store in session for the cart and checkout pages
        // Note: Using put() instead of flash() to persist across requests
        session()->put('coupon_code', $coupon->code);
        session()->put('coupon_discount', $discount);
        session()->put('discount_amount', $discount); // For compatibility with different methods
        session()->put('coupon_description', $discountDescription);
        session()->save(); // Ensure session is saved immediately
        
        return redirect()->back()->with('success', 'Coupon "' . $coupon->code . '" applied successfully: ' . $discountDescription);
    }

}
