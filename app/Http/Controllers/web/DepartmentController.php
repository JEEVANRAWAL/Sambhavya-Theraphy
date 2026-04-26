<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('teams')->get();
        return view('pages.team.index', compact('departments'));
    }

    public function show(Department $department)
    {
        return view('pages.team.teamsByDepartment', compact('department'));
    }
}
