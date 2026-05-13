<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class HomeController extends Controller
{
    public function index()
    {
        $bookedTimes = Booking::whereDate('booking_date', today())
            ->pluck('booking_time')
            ->map(fn($t) => \Carbon\Carbon::parse($t)->format('H:i'))
            ->toArray();

        return view('pages.home', compact('bookedTimes'));
    }
}
