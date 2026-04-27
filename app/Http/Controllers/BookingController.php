<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'psychologist_id' => 'required',
                'psychologist_name' => 'required',
                'schedule_datetime' => 'required',
                'package_type' => 'required',
                'package_name' => 'required',
                'package_price' => 'required|numeric',
                'payment_method' => 'required',
                'notes' => 'nullable'
            ]);

            // Calculate total with discount
            $discount = $validated['package_price'] * 0.2;
            $total = $validated['package_price'] - $discount;

            // Generate booking number
            $bookingNumber = 'BK' . date('Ymd') . rand(1000, 9999);

            // Create booking (adjust based on your database structure)
            $booking = [
                'booking_number' => $bookingNumber,
                'psychologist_name' => $validated['psychologist_name'],
                'schedule_datetime' => $validated['schedule_datetime'],
                'package_name' => $validated['package_name'],
                'total_price' => $total,
                // Add more fields as needed
            ];

            // Save to database
            // Booking::create($booking);

            return response()->json([
                'success' => true,
                'booking' => $booking
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}