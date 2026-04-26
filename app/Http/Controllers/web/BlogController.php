<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy("created_at","desc")->paginate(6);
        return view("pages.blog.index", compact("blogs"));
    }

    public function show($slug)
    {
        $blog = Blog::where("slug", $slug)->first();
        $blogs = Blog::where('id', '!=', $blog->id)->orderBy("created_at","desc")->paginate(4);
        $related_blogs = $blog->tag->blogs->where("id", "!=", $blog->id)->take(3);
        return view("pages.blog.blogDetail", compact("blog","blogs","related_blogs"));
    }
}
