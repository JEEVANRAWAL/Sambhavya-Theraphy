<?php

namespace App\Http\Controllers;

use App\Enums\ResourceType;
use App\Models\Resource;
use App\Models\Resource_Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::all();
        return view('admin.pages.resource_section.index', compact('resources'));
    }

    public function create()
    {
        $categories = Resource_Category::all();
        return view('admin.pages.resource_section.add', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:7048',
            'resource__category_id' => 'required|exists:resource__categories,id',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:1048576',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10048'
        ]);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('resources/thumbnails', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($request->title);

        $extra = [];
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('resources/files', 'public');
            $extra['file'] = 'storage/' . $path;
            $validated['type'] = ResourceType::FILE;
        }else if ($request->hasFile('image')) {
            $path = $request->file('image')->store('resources/images', 'public');
            $extra['image'] = 'storage/' . $path;
            $validated['type'] = ResourceType::IMAGE;
        }else {
            $validated['type'] = ResourceType::DETAIL;
        }
        if(!empty($extra)){
            $validated['extra'] = $extra;
        }

        Resource::create($validated);
            
        
        return redirect()->route('resource.index')->with('success', 'Resource added successfully.');
    }

    public function show(Resource $resource)
    {
        return view('admin.pages.resource_section.view', compact('resource'));
    }

    public function edit(Resource $resource)
    {
        $categories = Resource_Category::all();
        return view('admin.pages.resource_section.add', compact('resource', 'categories'));
    }

    public function update(Request $request, Resource $resource)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:7048',
            'resource__category_id' => 'required|exists:resource__categories,id',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:1048576',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10048'
        ]);

        if ($request->hasFile('thumbnail')) {
            if($resource->thumbnail) {
                // delete existing thumbnail
                if (file_exists(public_path($resource->thumbnail))) {
                    unlink(public_path($resource->thumbnail));
                }
            }

            $path = $request->file('thumbnail')->store('resources/thumbnails', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        $validated['slug'] = Str::slug($request->title);

        $extra = $resource->extra ?? [];
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('resources/files', 'public');
            $extra['file'] = 'storage/' . $path;
            $validated['type'] = ResourceType::FILE;
        }else if ($request->hasFile('image')) {
            $path = $request->file('image')->store('resources/images', 'public');
            $extra['image'] = 'storage/' . $path;
            $validated['type'] = ResourceType::IMAGE;
        }else {
            if($resource->type === ResourceType::DETAIL){
                $validated['type'] = ResourceType::DETAIL;
            }else{
                $validated['type'] = $resource->type;
            }
        }
        if(!empty($extra)){
            $validated['extra'] = $extra;
        }

        $resource->update($validated);
        
        return redirect()->route('resource.index')->with('success', 'Resource updated successfully.');
    }

    public function destroy(Resource $resource)
    {
        $resource->delete();
        return redirect()->route('resource.index')->with('success', 'Resource deleted successfully.');
    }
}
