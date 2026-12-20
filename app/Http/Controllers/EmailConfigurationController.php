<?php

namespace App\Http\Controllers;

use App\Models\EmailConfiguration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmailConfigurationController extends Controller
{
    public function index()
    {
        $configurations = EmailConfiguration::all();

        return view('admin.pages.emailConfiguration_section.index', compact('configurations'));
    }

    public function update(Request $request, EmailConfiguration $emailConfiguration)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'password' => [Rule::requiredIf(blank($emailConfiguration->getRawOriginal('password'))), 'nullable', 'string', 'max:255'],
            'email' => 'required|email|max:255',
        ]);

        // The saved password is never shown, so a blank field means keep it.
        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $emailConfiguration->update($validated);

        return redirect()->route('email-configuration.index')->with('success', 'Email Configuration updated successfully.');
    }
}
