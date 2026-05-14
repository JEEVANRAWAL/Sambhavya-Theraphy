<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(){
        $videos = Video::all();
        return view('admin.pages.videos_section.index', compact('videos'));
    }

    public function create(){
        return view('admin.pages.videos_section.add');
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string',
            'url' => 'required|url',
        ]);

        Video::create($request->only('title', 'url'));

        return redirect()->route('video.index')->with('success', 'Video added successfully.');
    }

    public function show(Video $video){
        return view('admin.pages.videos_section.view', compact('video'));
    }

    public function destroy(Video $video){
        $video->delete();
        return redirect()->route('video.index')->with('success', 'Video deleted successfully.');
    }
}
