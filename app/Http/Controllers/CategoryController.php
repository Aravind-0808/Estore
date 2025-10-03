<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //Admin
    public function index()
    {
        $Categories = Category::all();
        return view('admin.tables.category', compact('Categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'img_url' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);
        if ($request->hasFile('img_url')) {
            $validated['img_url'] = $request->file('img_url')->store('images', 'public');
        }
        Category::create($validated);
        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'img_url' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);
        if ($request->hasFile('img_url')) {
            if ($category->img_url) {
                \Storage::disk('public')->delete($category->img_url);
            }
            $validated['img_url'] = $request->file('img_url')->store('images', 'public');
        }
        $category->update($validated);
        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        if ($category->img_url) {
            \Storage::disk('public')->delete($category->img_url);
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

}

