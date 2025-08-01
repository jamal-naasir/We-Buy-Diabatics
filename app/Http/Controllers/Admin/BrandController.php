<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    // Display a listing of brands
    public function index()
    {
        $brands = Brand::all();
        return Inertia::render('Admin/Brands/Index', [
            'brands' => $brands,
            // 'meta_description' => $metaDescription ?: 'Browse all available brands in our store.'
        ]);
    }

    public function get()
    {
        $brands = Brand::all();
        return Inertia::render('Brand', [
            'brands' => $brands,
        ]);
    }


    // Show the form for creating a new brand
    public function create()
    {
        return Inertia::render('Admin/Brands/Create');
    }

    // Store a newly created brand
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // 'slug' => 'required|string|max:255|unique:brands,slug',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Accept only image files
            'meta_description' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('brands', 'public'); // Store in 'storage/app/public/brands'
            $validatedData['image'] = $imagePath;
        }
        // Create the brand
        Brand::create($validatedData);

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }

    // Show the form for editing a brand
    public function edit(Brand $brand)
    {
        // dd($request->all());
        return Inertia::render('Admin/Brands/Edit', [
            'brand' => $brand,
        ]);
    }

    // Update the specified brand
    public function update(Request $request, Brand $brand)
    {

        // dd($request->all());
        // Validate the request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            // 'slug' => 'required|string|max:255|unique:brands,slug,' . $brand->id,
            'image' => 'nullable', // Adjust validation rules as needed
            'meta_description' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
            // Store new image
            $imagePath = $request->file('image')->store('brands', 'public');
            $validatedData['image'] = $imagePath;
        }else{
            unset($validatedData['image']);
        }

        $brand->update($validatedData);

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    // Remove the specified brand
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}
