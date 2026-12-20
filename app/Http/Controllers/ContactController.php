<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Contact;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::paginate(10);

        return view('admin.pages.contact_section.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        return view('admin.pages.contact_section.view', compact('contact'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $organization = Organization::first();
        Contact::create($validated);

        // The submission is already saved, so a mail failure is logged instead of
        // being shown to the visitor.
        rescue(fn () => Mail::to($organization->email)->send(new ContactFormMail($validated)));

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
