<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\coupons_type;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $Coupons = Coupon::all();
        $CouponTypes = coupons_type::all();
        return view('admin.tables.coupon', compact('Coupons', 'CouponTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'type_id' => 'required|integer',
            'value' => 'required|numeric',
            'expiry_date' => 'required|date',
            'is_active' => 'required|boolean',
        ]);
        Coupon::create($validated);
        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully!');
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'type_id' => 'required|integer',
            'value' => 'required|numeric',
            'expiry_date' => 'required|date',
            'is_active' => 'required|boolean',
        ]);
        $coupon->update($validated);
        return redirect()->route('coupons.index')->with('success', 'Coupon updated successfully!');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('coupons.index')->with('success', 'Coupon deleted successfully!');
    }

    public function show(Coupon $coupon)
    {
        return response()->json($coupon);
    }
}
