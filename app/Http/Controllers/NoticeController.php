<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::all();
        return view("admin.pages.notice_section.index", compact('notices'));
    }

    public function create()
    {
        return view("admin.pages.notice_section.add");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:50048',
            'link' => 'nullable',
            'type' => 'required|string',
        ]);

        if($request->hasFile('image'))
        {
            $file = $request->file('image');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('notices', $fileName, 'public');
            $validated['image'] = 'storage/' . $path;
        }

        Notice::create($validated);
        return redirect()->route('notice.index')->with('success', 'Notice created successfully.');
    }

    public function show(Notice $notice)
    {
        return view("admin.pages.notice_section.view", compact('notice'));
    }

    public function edit(Notice $notice)
    {
        return view("admin.pages.notice_section.add", compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $validated = $request->validate([
            'text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:50048',
            'link' => 'nullable',
        ]);

        if($request->hasFile('image'))
        {
            $file = $request->file('image');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('notices', $fileName, 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $notice->update($validated);
        return redirect()->route('notice.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return redirect()->route('notice.index')->with('success', 'Notice deleted successfully.');
    }

    public function changeStatus($id)
    {
        $notice = Notice::find($id);
        $notice->status = !$notice->status;
        $notice->save();
        return redirect()->route('notice.index')->with('success', 'Notice status updated successfully.');
    }
}
