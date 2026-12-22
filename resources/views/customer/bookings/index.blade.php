<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">My Bookings</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Reservations</h1>

                <a href="{{ route('bookings.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded">
                    New Booking
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4">Reference</th>
                            <th class="p-4">Service</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr class="border-t">
                                <td class="p-4">{{ $booking->reference }}</td>
                                <td class="p-4">{{ $booking->service->name }}</td>
                                <td class="p-4">
                                    {{ $booking->booking_date->format('d M Y') }}
                                </td>
                                <td class="p-4">GHS {{ $booking->total_amount }}</td>
                                <td class="p-4">{{ ucfirst($booking->status) }}</td>
                                <td class="p-4">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="text-indigo-600">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500">
                                    You have no bookings yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>