<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('admin.pages.tags_section.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.pages.tags_section.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Tag::create($validated);

        return redirect()->route('tag.index')->with('success', 'Tag created successfully.');
    }

    public function show(Tag $tag)
    {
        return view('admin.pages.tags_section.view', compact('tag'));
    }

    public function edit(Tag $tag)
    {
        return view('admin.pages.tags_section.add', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $tag->update($validated);

        return redirect()->route('tag.index')->with('success', 'Tag updated successfully.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('tag.index')->with('success', 'Tag deleted successfully.');
    }
}
