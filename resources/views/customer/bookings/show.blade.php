<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Booking Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-sm space-y-4">

                <h1 class="text-2xl font-bold">
                    {{ $booking->reference }}
                </h1>

                <p><strong>Service:</strong> {{ $booking->service->name }}</p>
                <p><strong>Date:</strong> {{ $booking->booking_date->format('d M Y') }}</p>
                <p><strong>Time:</strong> {{ $booking->booking_time }}</p>
                <p><strong>Amount:</strong> GHS {{ $booking->total_amount }}</p>
                <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
                <p><strong>Notes:</strong> {{ $booking->notes ?? 'None' }}</p>

                @can('cancel', $booking)
                    <form method="POST"
                          action="{{ route('bookings.cancel', $booking) }}">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded">
                            Cancel Booking
                        </button>
                    </form>
                @endcan

                <a href="{{ route('bookings.index') }}"
                   class="inline-block text-indigo-600 mt-4">
                    Back to My Bookings
                </a>

            </div>
        </div>
    </div>
</x-app-layout>