<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PoliciesCategory; // Import your new model
use Illuminate\Validation\Rule; // Don't forget this for validation rules

class PoliciesCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = PoliciesCategory::orderBy('name', 'asc')->get();
        return view('admin.policy.policies_categories', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     * (Not directly used if using modal in index, but good to have)
     */
    public function create()
    {
        return redirect()->route('policies_categories.index'); // Redirect back to index
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:policies_categories,name', // Ensure unique name
        ]);

        PoliciesCategory::create([
            'name' => $request->name,
        ]);

        return redirect()->route('policies_categories.index')->with('success', 'Policy Category added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('policies_categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = PoliciesCategory::findOrFail($id);
        return response()->json($category); // Return JSON for AJAX modal population
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = PoliciesCategory::findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('policies_categories', 'name')->ignore($category->id), // Ignore current category's ID
            ],
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('policies_categories.index')->with('success', 'Policy Category updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = PoliciesCategory::findOrFail($id);

        // Optional: Add a check here if you have policies linked to this category
        // e.g., if ($category->policySopLibraries()->count() > 0) {
        //     return redirect()->back()->with('error', 'Cannot delete category with associated policies.');
        // }

        $category->delete();

        return redirect()->route('policies_categories.index')->with('success', 'Policy Category deleted successfully!');
    }
}