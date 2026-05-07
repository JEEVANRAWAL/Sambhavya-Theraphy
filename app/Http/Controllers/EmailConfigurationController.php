<?php

namespace App\Http\Controllers;

use App\Models\EmailConfiguration;
use Illuminate\Http\Request;

class EmailConfigurationController extends Controller
{
    public function index()
    {
        $configurations = EmailConfiguration::all();
        return view('admin.pages.emailConfiguration_section.index', compact('configurations'));
    }

    public function update(Request $request, EmailConfiguration $emailConfiguration)
    {
        $emailConfiguration->update($request->all());

        return redirect()->route('email-configuration.index')->with('success', 'Email Configuration updated successfully.');
    }
}
