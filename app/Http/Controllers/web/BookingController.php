<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Mail\QuestionnaireSubmitted;
use App\Models\Booking;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|min:6|max:20',
            'address' => 'nullable|string|max:255',
            'booking_type' => 'nullable|string|max:255',
            'report' => 'required|array',
            'report.*.question' => 'required|string',
            'report.*.answer' => 'present|nullable',
            'report.*.answer.*' => 'string',
        ]);

        // Address is optional on the form, but the column does not accept null.
        $data['address'] ??= '';

        $organization = Organization::first();

        $booking = Booking::create($data);

        // The submission is already saved, so a mail failure is logged instead of
        // being shown to the visitor.
        rescue(fn () => Mail::to($organization->email)->send(new QuestionnaireSubmitted($data)));

        return response()->json(['data' => $booking, 'message' => 'Booking created successfully'], 200);
    }
}
