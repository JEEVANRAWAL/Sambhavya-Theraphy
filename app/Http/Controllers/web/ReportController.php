<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Report;

class ReportController extends Controller
{
    public function show($slug)
    {
        $report = Report::where('slug', $slug)->firstOrFail();
        $reports = Report::where('id', '!=', $report->id)->orderBy('created_at', 'desc')->take(6)->get();

        return view('pages.publication.reportDetail', compact('report', 'reports'));
    }
}
