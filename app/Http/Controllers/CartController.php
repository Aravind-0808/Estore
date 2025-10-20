<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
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

    public function store(Request $request)
    {
        \Log::info('Cart store request received', [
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

        return redirect()->route('carts.index')->with('success', 'Cart created successfully!');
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

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->route('carts.index')->with('success', 'Cart deleted successfully!');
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
        return view('store.pages.checkout', compact('cartItems', 'address'));
    }
}
