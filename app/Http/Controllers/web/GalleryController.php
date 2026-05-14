<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(){
        $albums = Album::with('galleries')->get();
        return view('pages.gallery.album', compact('albums'));
    }

    public function show(Album $album){
        $photos = $album->galleries;
        return view('pages.gallery.photos', compact('photos', 'album'));
    }
}
