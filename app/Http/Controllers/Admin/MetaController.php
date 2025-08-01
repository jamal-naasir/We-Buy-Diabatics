<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\PageMetadata;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

class MetaController extends Controller
{
    // Show the metadata management page
    // public function index()
    // {
    //     $pages = PageMetadata::all();
    //     // dd($pages);
    //     return Inertia::render('Admin/ManageMeta', ['pages' => $pages]);
    // }

    public function index(Request $request)
    {
        $query = PageMetadata::query();

        // Apply search filter
        if ($request->filled('search')) {
            $query->where('page_name', 'like', "%{$request->search}%")
                  ->orWhere('meta_title', 'like', "%{$request->search}%");
        }

        // Apply sorting
        if ($request->filled('field') && in_array($request->field, ['page_name', 'meta_title'])) {
            $query->orderBy($request->field, $request->direction === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $metadata = $query->paginate(10)->withQueryString();

        return inertia('Admin/MetaTags', [
            'metadata' => $metadata,
            'filters' => $request->only(['search', 'field', 'direction']),
            'availableRoutes' => $this->getProjectRoutes(),
        ]);
    }
    /**
     * Store a newly created metadata record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_name' => [
                'required', 'string', 'max:255', 'unique:page_metadata,page_name',
                function ($attribute, $value, $fail) {
                    if (!in_array($value, $this->getProjectRoutes())) {
                        $fail('The provided route does not exist in the project.');
                    }
                }
            ],
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_tags' => 'nullable|string',
        ]);

        // Store the metadata
        PageMetadata::create($validated);

        return redirect()->route('metadata.index')->with('success', 'Meta data added successfully!');
    }

    /**
     * Update the specified metadata record.
     */
    public function update(Request $request, PageMetadata $metadata)
    {
        $validated = $request->validate([
            'page_name' => [
                'required', 'string', 'max:255', Rule::unique('page_metadata')->ignore($metadata->id),
                function ($attribute, $value, $fail) {
                    if (!in_array($value, $this->getProjectRoutes())) {
                        $fail('The provided route does not exist in the project.');
                    }
                }
            ],
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_tags' => 'nullable|string',
        ]);

        // Update the metadata
        $metadata->update($validated);

        return redirect()->route('metadata.index')->with('success', 'Meta data updated successfully!');
    }

    /**
     * Remove the specified metadata record.
     */
    public function destroy(PageMetadata $metadata)
    {
        $metadata->delete();
        return redirect()->route('metadata.index')->with('success', 'Meta data deleted successfully!');
    }

    /**
     * Retrieve all project routes.
     */
    private function getProjectRoutes()
    {
        return collect(Route::getRoutes())
            ->map(fn ($route) => $route->uri())
            ->unique()
            ->values()
            ->toArray();
    }
    // public function about()
    // {
    //     $metadata = PageMetadata::where('page_name', 'about')->first();
    //     return Inertia::render('About', [
    //         'meta_title' => $metadata->meta_title ?? 'About Us - We Buy Diabetic Supplies',
    //         'meta_description' => $metadata->meta_description ?? 'Learn more about our company.',
    //         'meta_tags' => json_decode($metadata->meta_tags, true) ?? []
    //     ]);
    // }
}
