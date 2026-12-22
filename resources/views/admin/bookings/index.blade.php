<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Booking Management</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4">Reference</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Service</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                            <tr class="border-t">
                                <td class="p-4">{{ $booking->reference }}</td>
                                <td class="p-4">{{ $booking->user->name }}</td>
                                <td class="p-4">{{ $booking->service->name }}</td>
                                <td class="p-4">
                                    {{ $booking->booking_date->format('d M Y') }}
                                    {{ $booking->booking_time }}
                                </td>
                                <td class="p-4">
                                    GHS {{ $booking->total_amount }}
                                </td>
                                <td class="p-4">
                                    {{ ucfirst($booking->status) }}
                                </td>
                                <td class="p-4">
                                    @if(in_array($booking->status, ['pending', 'confirmed']))
                                        <form method="POST"
                                              action="{{ route('admin.bookings.update', $booking) }}"
                                              class="flex gap-2">

                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                    class="rounded border-gray-300">
                                                @if($booking->status === 'pending')
                                                    <option value="confirmed">
                                                        Confirm
                                                    </option>
                                                @else
                                                    <option value="completed">
                                                        Complete
                                                    </option>
                                                @endif

                                                <option value="cancelled">
                                                    Cancel
                                                </option>
                                            </select>

                                            <button class="bg-indigo-600 text-white px-3 py-2 rounded">
                                                Save
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-500">
                                            Closed
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center">
                                    No bookings available.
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