<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'package' => 'required|string|max:255',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
        ]);

        $exists = Booking::where('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return back()->withErrors(['booking_time' => 'Waktu sudah dipesan. Silakan pilih waktu lain.']);
        }

        $booking = Booking::create([
            'booking_code' => strtoupper(uniqid('BOOK-')),
            'customer_name' => $validated['customer_name'],
            'phone_number' => $validated['phone_number'],
            'package' => $validated['package'],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
        ]);

        // --- LOGIC KIRIM WHATSAPP VIA FONNTE ---
        try {
            $message = "Halo *{$booking->customer_name}*,\n\n" .
                "Terima kasih telah melakukan booking di *Celestia Portrait*.\n\n" .
                "Berikut adalah detail reservasi Anda:\n" .
                "📌 *Kode Booking:* {$booking->booking_code}\n" .
                "📦 *Paket:* {$booking->package}\n" .
                "📅 *Tanggal:* " . \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') . "\n" .
                "⏰ *Waktu:* {$booking->booking_time} WIB\n\n" .
                "Mohon simpan pesan ini sebagai bukti booking. Sampai jumpa di studio!";

            Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN'),
            ])->post('https://api.fonnte.com/send', [
                        'target' => $booking->phone_number,
                        'message' => $message,
                        'countryCode' => '62', // Default Indonesia
                    ]);

        } catch (\Exception $e) {
            // Catat error di log jika API Fonnte bermasalah agar aplikasi tidak crash
            Log::error("Fonnte Error: " . $e->getMessage());
        }
        // --- END LOGIC FONNTE ---

        return redirect()->route('home')->with([
            'success' => 'Booking berhasil! Tim kami akan segera menghubungi WhatsApp Anda.',
            'booking_code' => $booking->booking_code,
        ]);
    }

    public function bookedTimes(Request $request)
    {
        $date = $request->query('date');

        $booked = Booking::whereDate('booking_date', $date)
            ->pluck('booking_time')
            ->map(fn($t) => \Carbon\Carbon::parse($t)->format('H:i'))
            ->toArray();

        return response()->json(['booked_times' => $booked]);
    }
}
