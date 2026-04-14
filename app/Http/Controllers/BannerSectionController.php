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
}
