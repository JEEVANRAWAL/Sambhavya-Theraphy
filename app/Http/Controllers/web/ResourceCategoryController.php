<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Resource_Category;
use Illuminate\Http\Request;

class ResourceCategoryController extends Controller
{
    public function index()
    {
        $categories = Resource_Category::with('resources')->get();
        return view('pages.resource.index', compact('categories'));
    }

    public function show(Resource_Category $resource_category)
    {
        return view('pages.resource.resourcesByCategory', compact('resource_category'));
    }
}
