<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('department')->get();

        return view('admin.pages.teams_section.index', compact('teams'));
    }

    public function create()
    {
        $departments = Department::all();

        return view('admin.pages.teams_section.add', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'image' => 'required|image|max:10000',
            'email' => 'nullable|email|unique:teams,email',
            'phone' => 'nullable|string|max:20',
            'nmc_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string',
            'position' => 'nullable|string|max:255',
            'expertise' => 'nullable|string',
            'facebook' => 'nullable',
            'twitter' => 'nullable',
            'linkedin' => 'nullable',
            'instagram' => 'nullable',
            'description' => 'nullable',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $filePath = $request->file('image')->store('teams', 'public');
            $data['image'] = 'storage/'.$filePath;
        }

        Team::create($data);

        return redirect()->route('team.index')->with('success', 'Team member created successfully.');
    }

    public function show(Team $team)
    {
        return view('admin.pages.teams_section.view', compact('team'));
    }

    public function edit(Team $team)
    {
        $departments = Department::all();

        return view('admin.pages.teams_section.add', compact('team', 'departments'));
    }

    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:10000',
            'email' => 'nullable|email|unique:teams,email,'.$team->id,
            'phone' => 'nullable|string|max:20',
            'nmc_no' => 'nullable|string|max:255',
            'qualifications' => 'nullable|string',
            'position' => 'nullable|string|max:255',
            'expertise' => 'nullable|string',
            'facebook' => 'nullable',
            'twitter' => 'nullable',
            'linkedin' => 'nullable',
            'instagram' => 'nullable',
            'description' => 'nullable',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($team->image) {
                $existingImagePath = str_replace('storage/', '', $team->image);
                if (file_exists(storage_path('app/'.$existingImagePath))) {
                    unlink(storage_path('app/'.$existingImagePath));
                }
            }
            $filePath = $request->file('image')->store('teams', 'public');
            $data['image'] = 'storage/'.$filePath;
        }

        $team->update($data);

        return redirect()->route('team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(Team $team)
    {
        if ($team->image) {
            $existingImagePath = str_replace('storage/', '', $team->image);
            if (file_exists(storage_path('app/'.$existingImagePath))) {
                unlink(storage_path('app/'.$existingImagePath));
            }
        }
        $team->delete();

        return redirect()->route('team.index')->with('success', 'Team member deleted successfully.');
    }
}
