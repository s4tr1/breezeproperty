<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with('images')
            ->where('status', 'available')
            ->latest()
            ->paginate(12);

        return view('properties.index', compact('properties'));
    }

    public function show($slug)
    {
        $property = Property::with('images')->where('slug', $slug)->firstOrFail();
        $relatedProperties = Property::where('type', $property->type)
            ->where('id', '!=', $property->id)
            ->where('status', 'available')
            ->limit(3)
            ->get();

        return view('properties.show', compact('property', 'relatedProperties'));
    }

    public function adminIndex()
    {
        $properties = Property::with('images')->latest()->paginate(10);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:house,apartment,villa,townhouse,land',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'address' => 'required|string',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'land_size' => 'nullable|integer|min:0',
            'building_size' => 'nullable|integer|min:0',
            'main_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'facilities' => 'nullable|array',
            'is_featured' => 'nullable|boolean',
        ]);

        // Upload main image
        $mainImagePath = $request->file('main_image')->store('properties', 'public');
        $validated['main_image'] = $mainImagePath;
        $validated['status'] = 'available';

        $property = Property::create($validated);

        // Upload additional images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $property = Property::with('images')->findOrFail($id);
        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:house,apartment,villa,townhouse,land',
            'status' => 'required|in:available,booked,sold',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'address' => 'required|string',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'land_size' => 'nullable|integer|min:0',
            'building_size' => 'nullable|integer|min:0',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'facilities' => 'nullable|array',
            'is_featured' => 'nullable|boolean',
        ]);

        // Update main image if provided
        if ($request->hasFile('main_image')) {
            if ($property->main_image) {
                Storage::disk('public')->delete($property->main_image);
            }
            $validated['main_image'] = $request->file('main_image')->store('properties', 'public');
        }

        $property->update($validated);

        // Add new images if provided
        if ($request->hasFile('images')) {
            $currentMaxOrder = $property->images()->max('order') ?? -1;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'order' => $currentMaxOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property berhasil diupdate!');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);

        // Delete main image
        if ($property->main_image) {
            Storage::disk('public')->delete($property->main_image);
        }

        // Delete additional images
        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()->route('admin.properties.index')
            ->with('success', 'Property berhasil dihapus!');
    }

    public function deleteImage($id)
    {
        $image = PropertyImage::findOrFail($id);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return response()->json(['success' => true]);
    }
}
