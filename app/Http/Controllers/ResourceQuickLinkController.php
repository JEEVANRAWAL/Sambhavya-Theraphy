<?php

namespace App\Http\Controllers;

use App\Models\ResourceQuickLink;
use Illuminate\Http\Request;

class ResourceQuickLinkController extends Controller
{
    public function index()
    {
        $resourceQuickLinks = ResourceQuickLink::all();
        return view('admin.pages.resourceQuicklink_section.index', compact('resourceQuickLinks'));
    }

    public function create()
    {
        return view('admin.pages.resourceQuicklink_section.add');
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'title' => 'required|string',
            'url' => 'required|url',
        ]);
        ResourceQuickLink::create($validated);
        return redirect()->route('resource-quick-links.index')->with('success', 'Resource quick link created successfully.');
    }

    public function show(ResourceQuickLink $resourceQuickLink)
    {
        return view('admin.pages.resourceQuicklink_section.view', compact('resourceQuickLink'));
    }

    public function edit(ResourceQuickLink $resourceQuickLink)
    {
        return view('admin.pages.resourceQuicklink_section.add', compact('resourceQuickLink'));
    }

    public function update(Request $request, ResourceQuickLink $resourceQuickLink)
    {
        $validated =$request->validate([
            'title' => 'required|string',
            'url' => 'required|url',
        ]);
        $resourceQuickLink->update($validated);
        return redirect()->route('resource-quick-links.index')->with('success', 'Resource quick link updated successfully.');
    }

    public function destroy(ResourceQuickLink $resourceQuickLink)
    {
        $resourceQuickLink->delete();
        return redirect()->route('resource-quick-links.index')->with('success', 'Resource quick link deleted successfully.');
    }
}
