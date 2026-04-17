<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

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
}
