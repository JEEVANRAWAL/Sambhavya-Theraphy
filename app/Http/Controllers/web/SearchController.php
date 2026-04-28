<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Publication;
use App\Models\Report;
use App\Models\Resource;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return view('pages.search.index', ['query' => '', 'results' => ['blogs' => [], 'reports' => [], 'resources' => []]]);
        }

        $blogs = Blog::where('title', 'LIKE', "%{$query}%")->get();

        $reports = Report::where('title', 'LIKE', "%{$query}%")->get();

        $resources = Resource::where('title', 'LIKE', "%{$query}%")->get();

        return view('pages.search.index', [
            'query' => $query,
            'results' => [
                'blogs' => $blogs,
                'reports' => $reports,
                'resources' => $resources,
            ]
        ]);
    }
}
