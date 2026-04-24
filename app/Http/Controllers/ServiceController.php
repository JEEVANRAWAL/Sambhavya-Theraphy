<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $serviceBlogs = Service::all();
        return view('admin.pages.servicesBlog_section.index', compact('serviceBlogs'));
    }

    public function create()
    {
        return view('admin.pages.servicesBlog_section.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:100048',
        ]);

        $final_data = $request->all();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('services_thumbnails', $fileName, 'public');
            $final_data['thumbnail'] = 'storage/' . $path;
        }

        Service::create($final_data);

        return redirect()->route('services_blog.index')->with('success', 'Service blog created successfully.');
    }

    public function show(Service $service)
    {
        return view('admin.pages.servicesBlog_section.view', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('admin.pages.servicesBlog_section.add', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'image|mimes:jpeg,png,jpg,gif,webp|max:100048',
        ]);

        $final_data = $request->all();

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('services_thumbnails', $fileName, 'public');
            $final_data['thumbnail'] = 'storage/' . $path;
        }

        $service->update($final_data);

        return redirect()->route('services_blog.index')->with('success', 'Service blog updated successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services_blog.index')->with('success', 'Service blog deleted successfully.');
    }
}
