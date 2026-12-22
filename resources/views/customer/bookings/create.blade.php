<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Book a Service
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow-sm">

                <h1 class="text-2xl font-bold mb-6">
                    Create a Reservation
                </h1>

                @if ($errors->any())
                    <div class="bg-red-50 text-red-700 p-4 rounded mb-6">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('bookings.store') }}"
                      class="space-y-6">

                    @csrf

                    <div>
                        <label for="service_id">Select Service</label>

                        <select id="service_id" name="service_id"
                                class="w-full rounded border-gray-300 mt-2"
                                required>

                            <option value="">Choose a service</option>

                            @foreach ($services as $service)
                                <option value="{{ $service->id }}"
                                    @selected(old('service_id') == $service->id)>
                                    {{ $service->name }}
                                    — GHS {{ $service->price }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="booking_date">Booking Date</label>

                        <input type="date" id="booking_date"
                               name="booking_date"
                               value="{{ old('booking_date') }}"
                               min="{{ now()->toDateString() }}"
                               class="w-full rounded border-gray-300 mt-2"
                               required>
                    </div>

                    <div>
                        <label for="booking_time">Booking Time</label>

                        <input type="time" id="booking_time"
                               name="booking_time"
                               value="{{ old('booking_time') }}"
                               class="w-full rounded border-gray-300 mt-2"
                               required>
                    </div>

                    <div>
                        <label for="notes">Additional Notes</label>

                        <textarea id="notes" name="notes" rows="4"
                                  maxlength="1000"
                                  class="w-full rounded border-gray-300 mt-2">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-3 rounded-lg">
                        Confirm Booking
                    </button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>