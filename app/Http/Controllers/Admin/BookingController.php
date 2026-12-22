<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'service'])
            ->latest()
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking)
    {
        Gate::authorize('update', $booking);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:confirmed,completed,cancelled'
            ],
        ]);

        $transitions = [
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['completed', 'cancelled'],
            'completed' => [],
            'cancelled' => [],
        ];

        if (!in_array(
            $validated['status'],
            $transitions[$booking->status] ?? [],
            true
        )) {
            return back()->withErrors([
                'status' => 'Invalid booking status transition.',
            ]);
        }

        $updated = Booking::whereKey($booking->id)
            ->where('status', $booking->status)
            ->update(['status' => $validated['status']]);

        if (!$updated) {
            return back()->withErrors([
                'status' => 'Booking has changed. Please try again.',
            ]);
        }

        return back()->with('success', 'Booking status updated.');
    }
}