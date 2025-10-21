<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Flight $flight)
    {
        return view('bookings.create', compact('flight'));
    }

    public function store(Request $request, Flight $flight)
    {
        $request->validate([
            'passenger_name' => 'required|string|max:100',
            'passenger_email' => 'required|email',
        ]);

        Booking::create([
            'user_id' => auth()->id(),
            'flight_id' => $flight->id,
            'passenger_name' => $request->passenger_name,
            'passenger_email' => $request->passenger_email,
            'status' => 'pending',
        ]);

        return redirect('/flights')->with('success', 'Tiket berhasil dipesan!');
    }
}