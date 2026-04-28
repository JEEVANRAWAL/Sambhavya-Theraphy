<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $booking = Booking::create($data);

        return response()->json(['data' => $booking, 'message' => 'Booking created successfully'], 200);
    }
}
