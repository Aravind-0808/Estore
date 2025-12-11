<?php

namespace App\Http\Controllers;

use App\Models\CarouselImage;
use Illuminate\Http\Request;
use Log;

class CarouselImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $CarouselImages = CarouselImage::orderBy('order')->get();
        return view('admin.tables.carousel_image', compact('CarouselImages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('Store method called', ['request' => $request->all()]);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image_url' => 'required|image|max:2048',
            'alt_text' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image_url')) {
            $file = $request->file('image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['image_url'] = 'images/' . $filename;
        }

        CarouselImage::create($validated);
        return redirect()->route('carousel-images.index')->with('success', 'Carousel Image created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CarouselImage $carouselImage)
    {
        return response()->json($carouselImage);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CarouselImage $carouselImage)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image_url' => 'nullable|image|max:2048',
            'alt_text' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image_url')) {
            if ($carouselImage->image_url && file_exists(public_path($carouselImage->image_url))) {
                unlink(public_path($carouselImage->image_url));
            }
            $file = $request->file('image_url');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['image_url'] = 'images/' . $filename;
        }

        $carouselImage->update($validated);
        return redirect()->route('carousel-images.index')->with('success', 'Carousel Image updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarouselImage $carouselImage)
    {
        if ($carouselImage->image_url && file_exists(public_path($carouselImage->image_url))) {
            unlink(public_path($carouselImage->image_url));
        }
        $carouselImage->delete();
        return redirect()->route('carousel-images.index')->with('success', 'Carousel Image deleted successfully!');
    }
}
