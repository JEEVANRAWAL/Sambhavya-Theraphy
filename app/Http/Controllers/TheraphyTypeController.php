<?php

namespace App\Http\Controllers;

use App\Models\Theraphy_type;
use Illuminate\Http\Request;

class TheraphyTypeController extends Controller
{
    public function index()
    {
        $theraphyTypes = Theraphy_type::all();
        return view("admin.pages.theraphyTypes_section.index", compact("theraphyTypes"));
    }

    public function create()
    {
        return view("admin.pages.theraphyTypes_section.add");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
        ]);

        Theraphy_type::create($validated);

        return redirect()->route('theraphy-type.index')->with('success', 'Theraphy type created successfully.');
    }

    public function show(Theraphy_type $theraphy_type)
    {
        return view("admin.pages.theraphyTypes_section.view", compact("theraphy_type"));
    }

    public function edit(Theraphy_type $theraphy_type)
    {
        return view("admin.pages.theraphyTypes_section.add", compact("theraphy_type"));
    }

    public function update(Request $request, Theraphy_type $theraphy_type)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
        ]);

        $theraphy_type->update($validated);

        return redirect()->route('theraphy-type.index')->with('success', 'Theraphy type updated successfully.');
    }

    public function destroy(Theraphy_type $theraphy_type)
    {
        $theraphy_type->delete();
        return redirect()->route('theraphy-type.index')->with('success', 'Theraphy type deleted successfully.');
    }

    public function changeStatus($id)
    {
        $theraphy_type = Theraphy_type::find($id);
        $theraphy_type->status = !$theraphy_type->status;
        $theraphy_type->save();
        return redirect()->route('theraphy-type.index')->with('success', 'Theraphy type status updated successfully.');
    }
}
