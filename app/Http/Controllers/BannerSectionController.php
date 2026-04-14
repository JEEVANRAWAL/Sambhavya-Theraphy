<?php

namespace App\Http\Controllers;

use App\Models\Banner_section;
use Illuminate\Http\Request;

class BannerSectionController extends Controller
{
    public function index()
    {
        $bannerSection_contents = Banner_section::all();
        return view('admin.pages.banner_section.index', compact('bannerSection_contents'));
    }

    public function update(Request $request, Banner_section $banner_section)
    {
        $validatedData = $request->validate([
            'banner_heading' => 'required|string|max:255',
            'banner_content' => 'required|string',
        ]);

        $banner_section->update($validatedData);

        return redirect()->route('banner_section.index')->with('success', 'Banner section updated successfully.');
    }
}
