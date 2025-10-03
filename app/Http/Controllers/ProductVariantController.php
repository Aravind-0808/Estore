<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    public function index()
    {
        $ProductVariants = ProductVariant::all();
        $Products = Product::all();
        return view('admin.tables.productvariant', compact('ProductVariants', 'Products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'color' => 'required|string|max:50',
            'size' => 'required|string|max:50',
            'stock_quantity' => 'required|integer',
        ]);
        ProductVariant::create($validated);
        return redirect()->route('product-variants.index')->with('success', 'Product Variant created successfully!');
    }

    public function update(Request $request, ProductVariant $productVariant)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'color' => 'required|string|max:50',
            'size' => 'required|string|max:50',
            'stock_quantity' => 'required|integer',
        ]);
        $productVariant->update($validated);
        return redirect()->route('product-variants.index')->with('success', 'Product Variant updated successfully!');
    }

    public function destroy(ProductVariant $productVariant)
    {
        $productVariant->delete();
        return redirect()->route('product-variants.index')->with('success', 'Product Variant deleted successfully!');
    }

    public function show(ProductVariant $productVariant)
    {
        return response()->json($productVariant);
    }
}
