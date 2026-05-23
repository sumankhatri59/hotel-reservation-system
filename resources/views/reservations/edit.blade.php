<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900">Edit Reservation</h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="bg-white p-8 rounded-2xl shadow">
                @csrf
                @method('PUT')

                <h3 class="text-lg font-bold text-gray-900 mb-4">Reservation Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold mb-1">Customer</label>
                        <select name="customer_id" class="w-full border rounded-lg p-3" required>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" @selected($reservation->customer_id == $customer->id)>
                                    {{ $customer->full_name }} - {{ $customer->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Room</label>
                        <select name="room_id" class="w-full border rounded-lg p-3" required>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" @selected($reservation->room_id == $room->id)>
                                    Room {{ $room->room_number }} - {{ $room->room_type }} - ${{ number_format($room->price_per_night, 2) }} / night
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Check-in Date</label>
                        <input type="date" name="check_in_date" value="{{ $reservation->check_in_date }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Check-out Date</label>
                        <input type="date" name="check_out_date" value="{{ $reservation->check_out_date }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Reservation Status</label>
                        <select name="status" class="w-full border rounded-lg p-3" required>
                            <option @selected($reservation->status == 'Pending')>Pending</option>
                            <option @selected($reservation->status == 'Confirmed')>Confirmed</option>
                            <option @selected($reservation->status == 'Checked In')>Checked In</option>
                            <option @selected($reservation->status == 'Checked Out')>Checked Out</option>
                            <option @selected($reservation->status == 'Cancelled')>Cancelled</option>
                        </select>
                    </div>

                    <div class="bg-gray-100 rounded-xl p-4">
                        <p class="text-sm text-gray-500">Current Total</p>
                        <h3 class="text-2xl font-bold text-gray-900 mt-1">
                            ${{ number_format($reservation->total_price, 2) }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $reservation->total_nights }} night(s)
                        </p>
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block font-semibold mb-1">Payment Method</label>
                            <select name="payment_method" class="w-full border rounded-lg p-3">
                                <option value="">Select payment method</option>
                                <option @selected($reservation->payment_method == 'Cash')>Cash</option>
                                <option @selected($reservation->payment_method == 'Credit Card')>Credit Card</option>
                                <option @selected($reservation->payment_method == 'Debit Card')>Debit Card</option>
                                <option @selected($reservation->payment_method == 'Bank Transfer')>Bank Transfer</option>
                                <option @selected($reservation->payment_method == 'Online Payment')>Online Payment</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Payment Status</label>
                            <select name="payment_status" class="w-full border rounded-lg p-3" required>
                                <option @selected($reservation->payment_status == 'Unpaid')>Unpaid</option>
                                <option @selected($reservation->payment_status == 'Partially Paid')>Partially Paid</option>
                                <option @selected($reservation->payment_status == 'Paid')>Paid</option>
                                <option @selected($reservation->payment_status == 'Refunded')>Refunded</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Amount Paid</label>
                            <input type="number" step="0.01" name="amount_paid" value="{{ $reservation->amount_paid }}" class="w-full border rounded-lg p-3" placeholder="e.g. 825">
                        </div>
                    </div>

                    <div class="mt-4 bg-gray-50 rounded-xl p-4">
                        <p class="text-sm text-gray-500">Balance Due</p>
                        <h3 class="text-xl font-bold text-gray-900 mt-1">
                            ${{ number_format(max($reservation->total_price - $reservation->amount_paid, 0), 2) }}
                        </h3>
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <label class="block font-semibold mb-1">Special Request</label>
                    <textarea name="special_request" rows="4" class="w-full border rounded-lg p-3">{{ $reservation->special_request }}</textarea>
                </div>

                <div class="mt-6">
                    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                        Update Reservation
                    </button>

                    <a href="{{ route('reservations.index') }}" class="ml-3 text-gray-600">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>