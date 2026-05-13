<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query();
 
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('booking_code', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }
 
        if ($request->filled('package')) {
            $query->where('package', $request->package);
        }
 
        $bookings = $query->latest()->paginate(10)->withQueryString();
 
        return view('admin.index', compact('bookings'));
    }

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete(); // Atau ganti status jadi 'cancelled' jika menggunakan soft delete

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
