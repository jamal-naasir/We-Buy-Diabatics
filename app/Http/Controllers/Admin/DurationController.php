<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Duration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

class DurationController extends Controller
{


    public function index(Request $request)
    {
        $query = Duration::query();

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

        $duration = $query->paginate(5)->withQueryString();
        // dd($duration);
        return inertia('Admin/Products/AvailableDuration', [
            'durations' => $duration,
            'filters' => $request->only(['search', 'field', 'direction']),
        ]);
    }
    /**
     * Store a newly created duration record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:durations,name',
        ]);

        // Store the duration
        Duration::create($validated);

        return redirect()->route('durations.index')->with('success', 'Meta data added successfully!');
    }

    /**
     * Update the specified duration record.
     */
    public function update(Request $request, Duration $duration)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:durations,name',
        ]);

        // Update the duration
        $duration->update($validated);

        return redirect()->route('durations.index')->with('success', 'Meta data updated successfully!');
    }

    /**
     * Remove the specified duration record.
     */
    public function destroy(Duration $duration)
    {
        $duration->delete();
        return redirect()->route('durations.index')->with('success', 'Meta data deleted successfully!');
    }

}
