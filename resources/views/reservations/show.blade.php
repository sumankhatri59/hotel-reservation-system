<x-app-layout>
    <style>
        @media print {
            nav,
            header,
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                font-size: 11px !important;
            }

            .print-wrapper {
                padding: 0 !important;
                margin: 0 !important;
                background: #ffffff !important;
            }

            .invoice-page {
                width: 100% !important;
                max-width: 100% !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .invoice-header {
                padding: 14px 18px !important;
                background: #111827 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .invoice-body {
                padding: 14px 18px !important;
            }

            .compact-card {
                padding: 10px 12px !important;
                border-radius: 8px !important;
                margin-bottom: 10px !important;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .print-grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 10px !important;
            }

            .summary-grid {
                display: grid !important;
                grid-template-columns: repeat(5, 1fr) !important;
                gap: 8px !important;
            }

            .payment-grid {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 10px !important;
            }

            h1 {
                font-size: 20px !important;
                margin: 0 !important;
            }

            h2, h3 {
                font-size: 13px !important;
                margin-bottom: 6px !important;
            }

            p {
                margin: 2px 0 !important;
            }

            table {
                font-size: 10px !important;
            }

            th, td {
                padding: 7px !important;
            }

            .footer-note {
                margin-top: 10px !important;
                padding-top: 8px !important;
                font-size: 10px !important;
            }

            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>

    <x-slot name="header">
        <div class="flex items-center justify-between no-print">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Reservation Invoice</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Booking confirmation, guest details and payment summary.
                </p>
            </div>

            <div class="flex gap-3">
                <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700">
                    Print Invoice
                </button>

                <a href="{{ route('reservations.index') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8 print-wrapper">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 invoice-page">

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <!-- Compact Invoice Header -->
                <div class="bg-gray-900 text-white p-6 invoice-header">
                    <div class="flex justify-between gap-6">
                        <div>
                            <h1 class="text-3xl font-bold">Hotel Reservation System</h1>
                            <p class="text-gray-300 mt-1">Reservation Invoice & Booking Confirmation</p>

                            <div class="mt-4 text-sm text-gray-300">
                                <p>Hotel Admin Office, Newcastle NSW, Australia</p>
                                <p>Email: reservations@hotel.com</p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-gray-300 text-sm">Invoice No.</p>
                            <p class="text-xl font-bold">INV-{{ str_pad($reservation->id, 5, '0', STR_PAD_LEFT) }}</p>

                            <p class="text-gray-300 text-sm mt-3">Date</p>
                            <p class="font-semibold">{{ now()->format('d M Y') }}</p>

                            <p class="text-gray-300 text-sm mt-3">Status</p>
                            <p class="font-semibold">{{ $reservation->status }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 invoice-body">

                    <!-- Guest + Room -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 print-grid">

                        <div class="border border-gray-200 rounded-xl p-4 compact-card">
                            <h3 class="text-lg font-bold text-gray-900">Guest Information</h3>

                            <div class="text-sm space-y-1 mt-2">
                                <p><strong>Name:</strong> {{ $reservation->customer->full_name }}</p>
                                <p><strong>Email:</strong> {{ $reservation->customer->email }}</p>
                                <p><strong>Phone:</strong> {{ $reservation->customer->phone ?? 'N/A' }}</p>
                                <p><strong>Address:</strong> {{ $reservation->customer->address ?? 'N/A' }}</p>

                                @if($reservation->customer->id_type == 'Driver Licence')
                                    <p><strong>ID Type:</strong> Driver Licence / ID</p>
                                    <p><strong>State:</strong> {{ $reservation->customer->license_state }}</p>
                                    <p><strong>Licence No:</strong> {{ $reservation->customer->license_number }}</p>
                                    <p><strong>Card No:</strong> {{ $reservation->customer->card_number }}</p>
                                @elseif($reservation->customer->id_type == 'Passport')
                                    <p><strong>ID Type:</strong> Passport</p>
                                    <p><strong>Passport No:</strong> {{ $reservation->customer->passport_number }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-xl p-4 compact-card">
                            <h3 class="text-lg font-bold text-gray-900">Room Information</h3>

                            <div class="text-sm space-y-1 mt-2">
                                <p><strong>Room Number:</strong> {{ $reservation->room->room_number }}</p>
                                <p><strong>Room Type:</strong> {{ $reservation->room->room_type }}</p>
                                <p><strong>Capacity:</strong> {{ $reservation->room->capacity }} guest(s)</p>
                                <p><strong>Price/Night:</strong> ${{ number_format($reservation->room->price_per_night, 2) }}</p>
                                <p><strong>Room Status:</strong> {{ $reservation->room->status }}</p>
                            </div>
                        </div>

                    </div>

                    <!-- Booking Summary -->
                    <div class="border border-gray-200 rounded-xl p-4 mt-4 compact-card">
                        <h3 class="text-lg font-bold text-gray-900">Booking Summary</h3>

                        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 mt-3 summary-grid">
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-gray-500 text-xs">Check-in</p>
                                <p class="font-bold">{{ $reservation->check_in_date }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-gray-500 text-xs">Check-out</p>
                                <p class="font-bold">{{ $reservation->check_out_date }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-gray-500 text-xs">Nights</p>
                                <p class="font-bold">{{ $reservation->total_nights }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-gray-500 text-xs">Reservation</p>
                                <p class="font-bold">{{ $reservation->status }}</p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-gray-500 text-xs">Payment</p>
                                <p class="font-bold">{{ $reservation->payment_status }}</p>
                            </div>
                        </div>

                        @if($reservation->special_request)
                            <div class="mt-3 bg-blue-50 rounded-lg p-3">
                                <p class="text-blue-700 font-semibold text-sm">Special Request</p>
                                <p class="text-sm">{{ $reservation->special_request }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Charges Table -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden mt-4 compact-card">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-900 text-white text-left">
                                    <th class="p-3">Description</th>
                                    <th class="p-3">Nights</th>
                                    <th class="p-3">Rate</th>
                                    <th class="p-3 text-right">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td class="p-3">Room {{ $reservation->room->room_number }} - {{ $reservation->room->room_type }}</td>
                                    <td class="p-3">{{ $reservation->total_nights }}</td>
                                    <td class="p-3">${{ number_format($reservation->room->price_per_night, 2) }}</td>
                                    <td class="p-3 text-right font-semibold">${{ number_format($reservation->total_price, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Payment + Total -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 payment-grid">

                        <div class="border border-gray-200 rounded-xl p-4 compact-card">
                            <h3 class="text-lg font-bold text-gray-900">Payment Details</h3>

                            <div class="text-sm space-y-1 mt-2">
                                <p><strong>Payment Method:</strong> {{ $reservation->payment_method ?? 'N/A' }}</p>
                                <p><strong>Payment Status:</strong> {{ $reservation->payment_status }}</p>
                                <p><strong>Amount Paid:</strong> ${{ number_format($reservation->amount_paid, 2) }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-900 text-white rounded-xl p-4 compact-card">
                            <h3 class="text-lg font-bold">Invoice Total</h3>

                            <div class="text-sm space-y-2 mt-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-300">Subtotal</span>
                                    <span>${{ number_format($reservation->total_price, 2) }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-300">Amount Paid</span>
                                    <span>${{ number_format($reservation->amount_paid, 2) }}</span>
                                </div>

                                <div class="border-t border-gray-700 pt-2 flex justify-between text-lg font-bold">
                                    <span>Balance Due</span>
                                    <span>${{ number_format($balanceDue, 2) }}</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="mt-5 border-t pt-4 text-center text-xs text-gray-500 footer-note">
                        <p>Thank you for choosing our hotel. This invoice was generated by the Hotel Reservation System.</p>
                        <p>For questions, please contact the hotel administration office.</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>