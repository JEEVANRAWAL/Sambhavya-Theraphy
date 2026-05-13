<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::all();
        return view('admin.pages.album.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.pages.album.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Album::create($request->only('name'));

        return redirect()->route('album.index')->with('success', 'Album created successfully.');
    }

    public function show(Album $album)
    {
        return view('admin.pages.album.view', compact('album'));
    }

    public function edit(Album $album)
    {
        return view('admin.pages.album.add', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $album->update($request->only('name'));

        return redirect()->route('album.index')->with('success', 'Album updated successfully.');
    }

    public function destroy(Album $album)
    {
        $album->delete();
        return redirect()->route('album.index')->with('success', 'Album deleted successfully.');
    }
}
