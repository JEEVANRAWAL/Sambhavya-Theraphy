<?php

namespace App\Http\Controllers;

use App\Models\QualifiedTherapy;
use Illuminate\Http\Request;

class QualifiedTherapyController extends Controller
{
    public function index(){
        $qalifiedTherapist_content = QualifiedTherapy::all();
        return view('admin.pages.qualifiedTherapist_section.index',compact('qalifiedTherapist_content'));
    }

    public function update(Request $request, QualifiedTherapy $qualifiedTherapy){
        $validated =$request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $qualifiedTherapy->update($validated);
        return redirect()->route('qualified-therapist.index')->with('success', 'Qualified Therapist content updated successfully.');
    }
}
