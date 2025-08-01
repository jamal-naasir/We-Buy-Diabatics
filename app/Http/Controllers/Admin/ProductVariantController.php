<?php
namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Models\Duration;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductVariantController extends Controller
{

    public function index(Request $request, Product $product)
{
    // Define the sortable fields
    $sortableFields = ['id', 'type', 'quantity', 'created_at'];

    // Get sorting parameters from request
    $sortField = $request->query('field', 'id'); // Default sort by 'id'
    $sortDirection = $request->query('direction', 'asc'); // Default direction 'asc'

    // Ensure sorting field is allowed
    if (!in_array($sortField, $sortableFields)) {
        $sortField = 'id';
    }

    // Get search query
    $search = $request->query('search');

    // Fetch paginated & filtered variants
    $variants = $product->variants()
        ->with('expiries')
        ->when($search, function ($query) use ($search) {
            $query->where('type', 'like', "%{$search}%");
        })
        ->orderBy($sortField, $sortDirection)
        ->paginate(10) // Paginate results (10 per page)
        ->withQueryString(); // Keep query parameters in pagination links

        // available durations
        $durations = Duration::all();


    return inertia('Admin/Products/Variants', [
        'variants' => $variants, // Paginated variants
        'product' => $product, // Pass the product details
        'filters' => [
            'search' => $search,
            'field' => $sortField,
            'direction' => $sortDirection,
        ],
        'availableDurations' => $durations->pluck('name'),
        // 'meta_description' => $metaDescription ?: "Browse all available variants of {$product->name} in our store."
    ]);
}

    // Show the form for creating a new product_variant
    public function create()
    {
        // $brands = Brand::all(); // Fetch all brands
        return inertia('Admin/Products/Variants'   );
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust validation rules as needed
            'expiries' => 'required|array',
            'expiries.*.expiry_duration' => 'required|string|max:255',
            'expiries.*.price' => 'required|numeric|min:0',
        ]);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('variants', 'public'); // Store in 'storage/app/public/brands'
            $validated['image'] = $imagePath;
        }
        $variant = $product->variants()->create($validated);

        foreach ($validated['expiries'] as $expiry) {
            $variant->expiries()->create($expiry);
        }

        return redirect()->route('products.variants.index', [
            'variants' => $product->variants()->with('expiries')->get(),
            'product' => $product,
            'success' => 'Variant created successfully!'
        ]);
    }


    // Show the form for editing a product_variant
    public function edit(ProductVariant $product_variant)
{

    return inertia('Admin/ProductVariants/Edit', [
        'product_variant' => $product_variant,
    ]);
}

    // Update the specified product_variant
    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        // dd($request->all());
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'image' => 'nullable', // Adjust validation rules as needed
            'expiries' => 'required|array',
            'expiries.*.expiry_duration' => 'required|string|max:255',
            'expiries.*.price' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($variant->image) {
                Storage::disk('public')->delete($variant->image);
            }
            // Store new image
            $imagePath = $request->file('image')->store('variants', 'public');
            $validated['image'] = $imagePath;
        }else{
            unset($validated['image']);
        }

        $variant->update($validated);

        $variant->expiries()->delete(); // Clear old expiries
        foreach ($validated['expiries'] as $expiry) {
            $variant->expiries()->create($expiry);
        }

        return redirect()->route('products.variants.index', [
            'variant' => $variant->load('expiries'),
            'product' => $product,
            'variants' => $product->variants()->with('expiries')->get(),
            'success' => 'Variant updated successfully!'
        ]);
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        $variant->expiries()->delete();
        $variant->delete();

        return redirect()->route('products.variants.index', [
            'variants' => $product->variants()->with('expiries')->get(),
            'product' => $product,
            'success' => 'Variant deleted successfully!',
        ]);
    }

}
