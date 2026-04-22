<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Questionary;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $contact = Contact::whereDate('created_at', Carbon::now())->count();
        $booking = Booking::count();
        $blog = Blog::count();
        $questionary = Questionary::count();

        return view('admin.pages.dashboard.index', compact('contact','booking','blog','questionary'));
    }
}
