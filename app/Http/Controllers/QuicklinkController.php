<?php

namespace App\Http\Controllers;

use App\Models\Quicklink;
use Illuminate\Http\Request;

class QuicklinkController extends Controller
{
    public function index()
    {
        $quicklinks = Quicklink::all();
        return view('admin.pages.quicklink_section.index', compact('quicklinks'));
    }

    public function create()
    {
        return view('admin.pages.quicklink_section.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        Quicklink::create($validated);
        return redirect()->route('quick-links.index')->with('success', 'Quick Link created successfully.');
    }

    public function show(Quicklink $quicklink)
    {
        return view('admin.pages.quicklink_section.view', compact('quicklink'));
    }

    public function edit(Quicklink $quicklink)
    {
        return view('admin.pages.quicklink_section.add', compact('quicklink'));
    }

    public function update(Request $request, Quicklink $quicklink)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        $quicklink->update($validated);
        return redirect()->route('quick-links.index')->with('success', 'Quick Link updated successfully.');
    }

    public function destroy(Quicklink $quicklink)
    {
        $quicklink->delete();
        return redirect()->route('quick-links.index')->with('success', 'Quick Link deleted successfully.');
    }

    public function changeHighlight($id)
    {
        $quicklinks = Quicklink::all();
        foreach ($quicklinks as $ql) {
            if ($ql->id != $id && $ql->highlighted) {
                $ql->highlighted = false;
                $ql->save();
            }
        }
        $quicklink = Quicklink::findOrFail($id);
        $quicklink->highlighted = !$quicklink->highlighted;
        $quicklink->save();

        return redirect()->route('quick-links.index')->with('success', 'Quick Link highlight status changed successfully.');
    }
}
