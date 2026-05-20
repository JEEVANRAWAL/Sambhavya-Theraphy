<?php

namespace App\Http\Controllers;

use App\Models\BecomeMember;
use Illuminate\Http\Request;

class BecomeMemberController extends Controller
{
    public function index(){
        $becomeMember = BecomeMember::all();
        return view('admin.pages.becomeMemberButton_customization.index', compact('becomeMember'));
    }

    public function update(Request $request, BecomeMember $becomeMember){
        $validated = $request->validate([
            'button_text' => 'required|string',
            'button_link' => 'required|url',
        ]);

        $becomeMember->update($validated);

        return redirect()->route('become-member-button.index')->with('success', 'Become Member Button updated successfully.');
    }
}
