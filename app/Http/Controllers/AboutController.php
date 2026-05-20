<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about_contents = About::all();
        return view('admin.pages.aboutUs_section.index', compact('about_contents'));
    }

    public function update(Request $request, About $about)
    {
        $validatedData = $request->validate([
            'about_heading' => 'required|string|max:255',
            'about_content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:20048',
            'our_mission' => 'required|string',
            'our_vision' => 'required|string',
            'longdescription' => 'nullable|string',
        ]);

        if($request->hasFile('thumbnail'))
        {
            $file = $request->file('thumbnail');
            $filename = time() .'.'. $file->getClientOriginalExtension();
            $path = $file->storeAs('about_thumbnails', $filename, 'public');
            $validatedData['thumbnail'] = 'storage/' . $path;
        }

        try {
            $about->update($validatedData);
        } catch (\Exception $e) {
            return redirect()->route('about_section.index')->with('error', 'An error occurred while updating the about section: ' . $e->getMessage());
        }
        return redirect()->route('about_section.index')->with('success', 'About section updated successfully.');
    }
}
