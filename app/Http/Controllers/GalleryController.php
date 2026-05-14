<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::all();
        return view('admin.pages.galllery_section.index', compact('galleries'));
    }

    public function create()
    {
        $albums = Album::all();
        return view('admin.pages.galllery_section.add', compact('albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:50048',
        ]);

        $imageName = $request->file('image')->getClientOriginalName();
        $path = 'storage/'.$request->file('image')->storeAs('galleries', $imageName, 'public');

        Gallery::create([
            'album_id' => $request->album_id,
            'image' => $path,
        ]);

        return redirect()->route('gallery.index')->with('success', 'Image added to gallery successfully.');
    }

    public function show(Gallery $gallery)
    {
        return view('admin.pages.galllery_section.view', compact('gallery'));
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('gallery.index')->with('success', 'Image deleted from gallery successfully.');
    }
}
