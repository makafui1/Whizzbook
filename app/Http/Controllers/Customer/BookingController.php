<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with('service')
            ->latest()
            ->paginate(10);

        return view('customer.bookings.index', compact('bookings'));
    }

    public function create()
    {
        Gate::authorize('create', Booking::class);

        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.bookings.create', compact('services'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Booking::class);

        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $service = Service::where('is_active', true)
            ->findOrFail($validated['service_id']);

        $booking = new Booking($validated);

        $booking->reference = 'WB-' . Str::upper(Str::random(12));
        $booking->total_amount = $service->price;
        $booking->status = 'pending';

        $request->user()->bookings()->save($booking);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $booking->load('service');

        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        Gate::authorize('cancel', $booking);

        $booking->status = 'cancelled';
        $booking->save();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking cancelled successfully.');
    }
}