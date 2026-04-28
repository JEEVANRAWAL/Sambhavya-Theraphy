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
        $data = json_decode($request->getContent(), true);
        $organization = Organization::first();

        $booking = Booking::create($data);

        Mail::to($organization->email)->bcc('davidrai441@gmail.com')->send(new QuestionnaireSubmitted($data));

        return response()->json(['data' => $booking, 'message' => 'Booking created successfully'], 200);
    }
}
