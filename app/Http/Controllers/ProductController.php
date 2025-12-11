<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Log;

class ProductController extends Controller
{
    public function index()
    {
        $Products = Product::all();
        $Brands = Brand::all();
        $Categories = Category::all();
        return view('admin.tables.product', compact('Products', 'Brands', 'Categories'));
    }

    public function store(Request $request)
    {
        Log::info('Store method called', ['request' => $request->all()]);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'primary_img_url' => 'required|image|max:2048',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'category_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'original_price' => 'required|numeric',
            'discount_percentage' => 'required|numeric',
            'discounted_price' => 'required|numeric',
        ]);
        if ($request->hasFile('primary_img_url')) {
            $file = $request->file('primary_img_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['primary_img_url'] = 'images/' . $filename;
        }
        // Handle multiple secondary images
        $secondaryImages = [];
        if ($request->hasFile('secondary_img_url_json')) {
            $files = $request->file('secondary_img_url_json');
            $i = 1;
            foreach ($files as $file) {
                $filename = time() . '_' . $i . '_' . $file->getClientOriginalName();
                $file->move(public_path('images'), $filename);
                $secondaryImages['img'.$i] = 'images/' . $filename;
                $i++;
            }
        }
        $validated['secondary_img_url_json'] = !empty($secondaryImages) ? json_encode($secondaryImages) : null;
        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'primary_img_url' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
            'category_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'original_price' => 'required|numeric',
            'discount_percentage' => 'nullable|numeric',
            'discounted_price' => 'nullable|numeric',
        ]);
        if ($request->hasFile('primary_img_url')) {
            if ($product->primary_img_url && file_exists(public_path($product->primary_img_url))) {
                unlink(public_path($product->primary_img_url));
            }
            $file = $request->file('primary_img_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['primary_img_url'] = 'images/' . $filename;
        }
        // Handle multiple secondary images
        $secondaryImages = [];
        if ($request->hasFile('secondary_img_url_json')) {
            $files = $request->file('secondary_img_url_json');
            $i = 1;
            foreach ($files as $file) {
                $filename = time() . '_' . $i . '_' . $file->getClientOriginalName();
                $file->move(public_path('images'), $filename);
                $secondaryImages['img'.$i] = 'images/' . $filename;
                $i++;
            }
        } else if ($product->secondary_img_url_json) {
            // Keep existing images if not updated
            $secondaryImages = json_decode($product->secondary_img_url_json, true);
        }
        $validated['secondary_img_url_json'] = !empty($secondaryImages) ? json_encode($secondaryImages) : null;
        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->primary_img_url && file_exists(public_path($product->primary_img_url))) {
            unlink(public_path($product->primary_img_url));
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }
}
