<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{

    //Admin
    public function index()
    {
        $Brands = Brand::all();
        return view('admin.tables.brand', compact('Brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'img_url' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('img_url')) {
            $file = $request->file('img_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['img_url'] = 'images/' . $filename;
        }

        Brand::create($validated);

        return redirect()->route('brands.index')->with('success', 'Brand created successfully!');
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'img_url' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('img_url')) {
            // delete old image
            if ($brand->img_url && file_exists(public_path($brand->img_url))) {
                unlink(public_path($brand->img_url));
            }
            $file = $request->file('img_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['img_url'] = 'images/' . $filename;
        }

        $brand->update($validated);

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully!');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->img_url && file_exists(public_path($brand->img_url))) {
            unlink(public_path($brand->img_url));
        }
        $brand->delete();

        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully!');
    }

    // Show a single brand (for resource route)
    public function show(Brand $brand)
    {
        // You can customize this to return a view if you have one
        return response()->json($brand);
    }

    //Store
    public function showbrands()
    {
        $brands = Brand::where('is_active', true)->get();
        return view('store.components.brand', compact('brands'));
    }
}
