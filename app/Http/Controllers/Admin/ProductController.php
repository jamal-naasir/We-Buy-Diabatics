<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display a list of products
    // public function index()
    // {
    //     $products = Product::all();
    //     return Inertia::render('Admin/Products/Index', ['products' => $products]);
    // }
    public function index()
    {
        $products = Product::with('brand','category')->get(); // Eager load categories

        return inertia('Admin/Products/Index', [
            'products' => $products,
        ]);
    }

    // Show the form for creating a new product
    public function create()
    {
        $brands = Brand::all(); // Fetch all brands
        $categories = Category::all();
        return inertia('Admin/Products/Create', ['brands' => $brands, 'categories'=>$categories]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Accept only image files
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'boolean', // Add validation for status
            'meta_description' => 'nullable|string|max:255',
            'meta_tags' => 'nullable|string|max:255',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public'); // Store in 'storage/app/public/brands'
            $validatedData['image'] = $imagePath;
        }
        $validatedData['status'] = $request->status ?? true; // Set default status to true
        // Create the product
        Product::create($validatedData);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }


    // Show the form for editing a product
    public function edit(Product $product)
    {
        // Fetch all brands for the dropdown
        $brands = Brand::all();
        $categories = Category::all();

        // Load the product with its brand relationship
        $product->load('brand','category');

        return inertia('Admin/Products/Edit', [
            'product' => $product,
            'brands' => $brands,
            'categories' => $categories
        ]);
    }

    public function show(Product $product)
    {
        // Fetch all product_variants for the product
        return inertia('Admin/Products/Show', [
            'product' => $product,
            'variants' => $product->load('variants')->variants,
        ]);
    }
    // Update the specified product
    public function update(Request $request, Product $product)
    {
        // dd($request->all());
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable', // Accept only image files
            'brand_id' => 'required|exists:brands,id', // Validate brand_id
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
            'meta_tags' => 'nullable|string|max:255',
        ]);
        // Handle file upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Store new image
            $imagePath = $request->file('image')->store('products', 'public');
            $validatedData['image'] = $imagePath;
        }else{
            unset($validatedData['image']);
        }
        // dd($validatedData);

        // Update the product
        $product->update($validatedData);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }



    // Delete the specified product
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update([
            'status' => !$product->status,
        ]);

        return back()->with('success', 'Product status updated successfully');
    }

}
