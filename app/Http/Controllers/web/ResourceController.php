<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function show($slug)
    {
        $resource = Resource::where("slug", $slug)->firstOrFail();
        return view("pages.resource.resourceDetail", compact("resource"));
    }
}
