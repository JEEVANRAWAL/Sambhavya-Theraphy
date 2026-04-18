<?php

namespace App\Http\Controllers;

use App\Models\Resource_Category;
use Illuminate\Http\Request;

class ResourceCategoryController extends Controller
{
    public function index()
    {
        $resourceCategories = Resource_Category::all();
        return view('admin.pages.resourceCategory_section.index', compact('resourceCategories'));
    }

    public function create()
    {
        return view('admin.pages.resourceCategory_section.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Resource_Category::create($validated);
        return redirect()->route('resource-category.index')->with('success', 'Resource category created successfully.');
    }

    public function show(Resource_Category $resource_category)
    {
        return view('admin.pages.resourceCategory_section.view', compact('resource_category'));
    }

    public function edit(Resource_Category $resource_category)
    {
        return view('admin.pages.resourceCategory_section.add', compact('resource_category'));
    }

    public function update(Request $request, Resource_Category $resource_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $resource_category->update($validated);
        return redirect()->route('resource-category.index')->with('success', 'Resource category updated successfully.');
    }

    public function destroy(Resource_Category $resource_category)
    {
        $resource_category->delete();
        return redirect()->route('resource-category.index')->with('success', 'Resource category deleted successfully.');
    }
}
