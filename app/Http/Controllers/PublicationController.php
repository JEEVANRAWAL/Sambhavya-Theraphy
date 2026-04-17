<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::all();
        return view('admin.pages.publication_section.index', compact('publications'));
    }

    public function create()
    {
        return view('admin.pages.publication_section.add');
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:255',
        ]);

        Publication::create($validated);

        return redirect()->route('publication.index')->with('success', 'Publication created successfully.');
    }

    public function show(Publication $publication)
    {
        return view('admin.pages.publication_section.view', compact('publication'));
    }

    public function edit(Publication $publication)
    {
        return view('admin.pages.publication_section.add', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:255',
        ]);

        $publication->update($validated);

        return redirect()->route('publication.index')->with('success', 'Publication updated successfully.');
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();
        return redirect()->route('publication.index')->with('success', 'Publication deleted successfully.');
    }
}
