<?php

namespace App\Http\Controllers;

use App\Exports\BookingsExport;
use App\Models\Booking;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();

        return view('admin.pages.booking_section.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        return view('admin.pages.booking_section.view', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('booking.index')->with('success', 'Booking deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new BookingsExport, 'bookings.xlsx');
    }
}
