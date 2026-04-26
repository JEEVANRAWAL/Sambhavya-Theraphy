<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index()
    {
        $publications = Publication::with("reports")->get();
        return view('pages.publication.reports', compact('publications'));
    }

    public function show(Publication $publication)
    {
        return view('pages.publication.reportsByPublication', compact('publication'));
    }
}
