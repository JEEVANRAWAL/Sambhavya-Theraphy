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
        $resources = Resource::where("id", "!=", $resource->id)->orderBy("created_at", "desc")->take(6)->get();
        return view("pages.resource.resourceDetail", compact("resource", "resources"));
    }
}
