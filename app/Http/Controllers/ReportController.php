<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use function Symfony\Component\String\s;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('publication')->get();
        return view('admin.pages.report_section.index', compact('reports'));
    }

    public function create()
    {
        $publications = Publication::all();
        return view('admin.pages.report_section.add', compact('publications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'publication_id' => 'required|exists:publications,id',
            'thumbnail' => 'required|image|mimes:png,jpg,jpeg,webp|max:7048',
            'file' => 'required|mimes:pdf|max:1048576',
            'description' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('reports/thumbnails', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        if($request->hasFile('file')) {
            $path = $request->file('file')->store('reports/files', 'public');
            $validated['file'] = 'storage/' . $path;
        }

        Report::create($validated);
        return redirect()->route('report.index')->with('success', 'Report created successfully.');
    }

    public function show(Report $report)
    {
        return view('admin.pages.report_section.view', compact('report'));
    }

    public function edit(Report $report)
    {
        $publications = Publication::all();
        return view('admin.pages.report_section.add', compact('report', 'publications'));
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'publication_id' => 'required|exists:publications,id',
            'thumbnail' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:7048',
            'file' => 'nullable|mimes:pdf|max:1048576',
            'description' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if($request->hasFile('thumbnail')) {
            if($report->thumbnail) {
                Storage::disk('public')->delete(str_replace('storage/', '', $report->thumbnail));
            }
            $path = $request->file('thumbnail')->store('reports/thumbnails', 'public');
            $validated['thumbnail'] = 'storage/' . $path;
        }

        if($request->hasFile('file')) {
            if($report->file) {
                Storage::disk('public')->delete(str_replace('storage/', '', $report->file));
            }
            $path = $request->file('file')->store('reports/files', 'public');
            $validated['file'] = 'storage/' . $path;
        }

        $report->update($validated);
        return redirect()->route('report.index')->with('success', 'Report updated successfully.');
    }

    public function destroy(Report $report)
    {
        if($report->thumbnail) {
            Storage::disk('public')->delete(str_replace('storage/', '', $report->thumbnail));
        }
        if($report->file) {
            Storage::disk('public')->delete(str_replace('storage/', '', $report->file));
        }
        $report->delete();
        return redirect()->route('report.index')->with('success', 'Report deleted successfully.');
    }
}
