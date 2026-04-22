<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('admin.pages.departments_section.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.pages.departments_section.add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Department::create($validated);

        return redirect()->route('department.index')->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        return view('admin.pages.departments_section.view', compact('department'));
    }

    public function edit(Department $department)
    {
        return view('admin.pages.departments_section.add', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department->update($validated);

        return redirect()->route('department.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('department.index')->with('success', 'Department deleted successfully.');
    }
}
