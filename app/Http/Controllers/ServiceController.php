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
}
