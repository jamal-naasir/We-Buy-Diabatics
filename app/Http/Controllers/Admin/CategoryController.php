<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Display a listing of categories
    public function index(Request $request)
    {
        $query = Category::with('brand');
        $brands = Brand::all();
        // dd($query);
        // Apply search filter
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Apply sorting
        if ($request->filled('field') && in_array($request->field, ['name'])) {
            $query->orderBy($request->field, $request->direction === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $category = $query->paginate(5)->withQueryString();
        // dd($duration);
        return inertia('Admin/Products/Categories', [
            'categories' => $category,
            'brands' => $brands,
            'filters' => $request->only(['search', 'field', 'direction']),
        ]);

    }

    // Show the form for creating a new category
    public function create()
    {
        $brands = Brand::all(); // Get all brands
        return inertia('Admin/Products/Categories', [
            'brands' => $brands,
        ]);
    }

    // Store a newly created category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'nullable|numeric', // Validate brands as an array
        ]);

        Category::create($validated);
        

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    // Show the form for editing a category

    public function edit(Category $category)
    {
        $brands = Brand::all(); // Get all brands
        return inertia('Admin/Categories/Edit', [
            'category' => $category->load('brand'), // Load the brands relationship
            'brands' => $brands,
        ]);
    }

    // Update the specified category
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'nullable|numeric', // Validate brands as an array
        ]);

        $category->update($validated);

        // Sync brands for the category
        // if ($request->has('brands')) {
        //     $category->brands()->sync($request->brands);
        // } else {
        //     $category->brands()->detach(); // Remove all brands if none are selected
        // }

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    // Remove the specified category
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}