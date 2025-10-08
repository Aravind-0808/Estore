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
        $query = Product::query();

        // Search by product name, brand, or category
        $search = request('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhereHas('brand', function($b) use ($search) {
                      $b->where('name', 'like', "%$search%") ;
                  })
                  ->orWhereHas('category', function($c) use ($search) {
                      $c->where('name', 'like', "%$search%") ;
                  });
            });
        }

        // Filter by brand
        if (request()->filled('brand_id')) {
            $query->where('brand_id', request('brand_id'));
        }

        // Filter by category
        if (request()->filled('category_id')) {
            $query->where('category_id', request('category_id'));
        }


        // Price range mapping from price_range radio
        $priceRanges = [
            0 => ['from' => null, 'to' => null],
            1 => ['from' => 0, 'to' => 100],
            2 => ['from' => 100, 'to' => 200],
            3 => ['from' => 200, 'to' => 300],
            4 => ['from' => 300, 'to' => 400],
            5 => ['from' => 400, 'to' => 500],
        ];
        $selectedPrice = request('price_range');
        if ($selectedPrice !== null && isset($priceRanges[$selectedPrice])) {
            $range = $priceRanges[$selectedPrice];
            if ($range['from'] !== null) {
                $query->where('discounted_price', '>=', $range['from']);
            }
            if ($range['to'] !== null) {
                $query->where('discounted_price', '<=', $range['to']);
            }
        }

    $products = $query->with(['brand', 'category'])->paginate(6)->appends(request()->query());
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