<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Process Check-in Payment</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Review guest details, record payment and complete check-in.
                </p>
            </div>

            <a href="{{ route('operations.index', 'check-ins') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                Back to Check-ins
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Guest and Room Details -->
                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-white rounded-2xl shadow p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Guest Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <p><span class="font-semibold">Name:</span> {{ $reservation->customer->full_name ?? 'N/A' }}</p>
                            <p><span class="font-semibold">Email:</span> {{ $reservation->customer->email ?? 'N/A' }}</p>
                            <p><span class="font-semibold">Phone:</span> {{ $reservation->customer->phone ?? 'N/A' }}</p>
                            <p><span class="font-semibold">Address:</span> {{ $reservation->customer->address ?? 'N/A' }}</p>

                            @if($reservation->customer && $reservation->customer->id_type == 'Driver Licence')
                                <p><span class="font-semibold">ID Type:</span> Driver Licence / ID</p>
                                <p><span class="font-semibold">State:</span> {{ $reservation->customer->license_state }}</p>
                                <p><span class="font-semibold">Licence No:</span> {{ $reservation->customer->license_number }}</p>
                                <p><span class="font-semibold">Card No:</span> {{ $reservation->customer->card_number }}</p>
                            @elseif($reservation->customer && $reservation->customer->id_type == 'Passport')
                                <p><span class="font-semibold">ID Type:</span> Passport</p>
                                <p><span class="font-semibold">Passport No:</span> {{ $reservation->customer->passport_number }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Booking Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-gray-500 text-sm">Room</p>
                                <p class="font-bold mt-1">
                                    Room {{ $reservation->room->room_number ?? 'N/A' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $reservation->room->room_type ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-gray-500 text-sm">Check-in</p>
                                <p class="font-bold mt-1">{{ $reservation->check_in_date }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-gray-500 text-sm">Check-out</p>
                                <p class="font-bold mt-1">{{ $reservation->check_out_date }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-gray-500 text-sm">Total Nights</p>
                                <p class="font-bold mt-1">{{ $reservation->total_nights }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-gray-500 text-sm">Booking Status</p>
                                <p class="font-bold mt-1">{{ $reservation->status }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="text-gray-500 text-sm">Current Payment</p>
                                <p class="font-bold mt-1">{{ $reservation->payment_status }}</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Payment Form -->
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Before Check-in</h3>

                    <div class="space-y-4 mb-6">
                        <div class="bg-gray-100 rounded-xl p-4">
                            <p class="text-gray-500 text-sm">Booking Total</p>
                            <h4 class="text-2xl font-bold mt-1">
                                ${{ number_format($reservation->total_price, 2) }}
                            </h4>
                        </div>

                        <div class="bg-green-50 rounded-xl p-4">
                            <p class="text-green-700 text-sm">Already Paid</p>
                            <h4 class="text-2xl font-bold text-green-700 mt-1">
                                ${{ number_format($reservation->amount_paid, 2) }}
                            </h4>
                        </div>

                        <div class="bg-red-50 rounded-xl p-4">
                            <p class="text-red-700 text-sm">Balance Due</p>
                            <h4 class="text-2xl font-bold text-red-700 mt-1">
                                ${{ number_format($balanceDue, 2) }}
                            </h4>
                        </div>
                    </div>

                    <form action="{{ route('reservations.processCheckIn', $reservation) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-1">Payment Method</label>
                                <select name="payment_method" class="w-full border rounded-lg p-3" required>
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
                                    <option value="">Select status</option>
                                    <option value="Paid" @selected($reservation->payment_status == 'Paid')>Paid</option>
                                    <option value="Partially Paid" @selected($reservation->payment_status == 'Partially Paid')>Partially Paid</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">
                                    Guest must pay before check-in. Unpaid check-in is not allowed.
                                </p>
                            </div>

                            <div>
                                <label class="block font-semibold mb-1">Amount Paid</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    name="amount_paid"
                                    value="{{ old('amount_paid', $reservation->amount_paid > 0 ? $reservation->amount_paid : $reservation->total_price) }}"
                                    class="w-full border rounded-lg p-3"
                                    required
                                >
                            </div>

                            <button class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                                Record Payment & Check In
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>