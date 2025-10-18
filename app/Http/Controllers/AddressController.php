<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    //Admin 
    public function index()
    {
        $Addresses = Address::all();
        return view('admin.tables.address', compact('Addresses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'door_no' => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
        ]);
        Address::create($validated);
        return redirect()->route('addresses.index')->with('success', 'Address created successfully!');
    }

    public function update(Request $request, Address $address)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'door_no' => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
        ]);
        $address->update($validated);
        return redirect()->route('addresses.index')->with('success', 'Address updated successfully!');
    }

    public function destroy(Address $address)
    {
        $address->delete();
        return redirect()->route('addresses.index')->with('success', 'Address deleted successfully!');
    }

    public function show(Address $address)
    {
        return response()->json($address);
    }

    //Store

    public function saveAddress(Request $request)
    {
        // Validate store-submitted address. Do not require user_id from the request;
        // assign the authenticated user's id instead.
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'door_no' => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
        ]);

        $validated['user_id'] = auth()->id();
        $address = Address::create($validated);

        // Redirect to the store checkout page with a flash message so blades can display it.
        return redirect()->route('store.checkout')->with('success', 'Address saved successfully!')->with('address', $address);
    }

    public function showAddress($id)
    {
        $address = Address::find($id);
        if ($address) {
            // Redirect to checkout (or previous page) with the selected address in session
            return redirect()->route('store.checkout')->with('address', $address);
        }

        return redirect()->route('store.checkout')->with('error', 'Address not found');
    }

    public function updateAddress(Request $request, $id)
    {
        $address = Address::find($id);
        if (!$address) {
            return redirect()->route('store.checkout')->with('error', 'Address not found');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'country_code' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'door_no' => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
        ]);

        $address->update($validated);
        // Redirect back to the checkout page so blades can show the updated address.
        return redirect()->route('store.checkout')->with('success', 'Address updated successfully!')->with('address', $address);
    }
}
