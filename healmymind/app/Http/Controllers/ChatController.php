<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ChatMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index($bookingNumber)
    {
        // Cari booking berdasarkan booking_number
        $booking = Booking::where('booking_number', $bookingNumber)
            ->with(['psychologist', 'user'])
            ->firstOrFail();
        
        // Verify user has access to this chat
        if (auth()->id() !== $booking->user_id && auth()->id() !== $booking->psychologist_id) {
            abort(403, 'Unauthorized access');
        }

        return view('chat.index', compact('booking'));
    }

    public function send(Request $request, $bookingId)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $booking = Booking::findOrFail($bookingId);
        
        // Determine sender type
        $senderType = (auth()->id() === $booking->psychologist_id) ? 'psychologist' : 'client';

        $message = ChatMessage::create([
            'booking_id' => $bookingId,
            'user_id' => auth()->id(),
            'sender_type' => $senderType,
            'message' => $request->message,
        ]);

        return response()->json([
            'success' => true,
            'message' => $message->load('user')
        ]);
    }

    public function getMessages($bookingId)
    {
        $messages = ChatMessage::where('booking_id', $bookingId)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        ChatMessage::where('booking_id', $bookingId)
            ->where('user_id', '!=', auth()->id())
            ->update(['is_read' => true]);

        return response()->json($messages);
    }
}