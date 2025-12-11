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
            $file = $request->file('img_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['img_url'] = 'images/' . $filename;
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
            if ($category->img_url && file_exists(public_path($category->img_url))) {
                unlink(public_path($category->img_url));
            }
            $file = $request->file('img_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['img_url'] = 'images/' . $filename;
        }
        $category->update($validated);
        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        if ($category->img_url && file_exists(public_path($category->img_url))) {
            unlink(public_path($category->img_url));
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

}

