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
}
