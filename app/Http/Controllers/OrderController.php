<?php

namespace App\Http\Controllers;

use App\Models\Order;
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
        return response()->json($order);
    }
}
