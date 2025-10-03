<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use GuzzleHttp\Psr7\Request;
use Illuminate\View\View;
use Log;

class StoreController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $products = Product::all()->take(8);
        return view('store.index', compact('categories', 'brands', 'products'));
    }

    public function shop()
    {
        $products = Product::all()->take(12);
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();

        return view('store.pages.shop', compact('products', 'categories', 'brands'));
    }

    public function details($id)
    {
        $product = Product::with('variants')->findOrFail($id);

        // Build distinct sizes & colors from variants
        $sizes = $product->variants->pluck('size')->unique()->values();
        $colors = $product->variants->pluck('color')->unique()->values();

        // Pass variant matrix (grouped by size then color with stock)
        $variantMatrix = $product->variants
            ->groupBy('size')
            ->map(function ($group) {
                return $group->keyBy('color')->map(function ($variant) {
                    return [
                        'id' => $variant->id,
                        'stock' => $variant->stock_quantity,
                        'color' => $variant->color,
                        'size' => $variant->size,
                    ];
                });
            });

        Log::info('Product details', [
            'product' => $product->id,
            'sizes' => $sizes,
            'colors' => $colors,
        ]);
        return view('store.pages.details', compact('product', 'sizes', 'colors', 'variantMatrix'));
    }
}