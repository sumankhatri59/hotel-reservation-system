<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">{{ $title }}</h2>
                <p class="text-sm text-gray-500 mt-1">
                    View guest and room details for hotel daily operations.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Total Records</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $reservations->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Date</p>
                    <h3 class="text-xl font-bold mt-2">{{ now('Australia/Sydney')->format('d M Y') }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Operation Type</p>
                    <h3 class="text-xl font-bold mt-2">{{ $title }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-900 text-white text-left">
                            <th class="p-4">Guest</th>
                            <th class="p-4">Contact</th>
                            <th class="p-4">Room</th>
                            <th class="p-4">Check-in</th>
                            <th class="p-4">Check-out</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Payment</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4 font-bold">
                                    {{ $reservation->customer->full_name ?? 'N/A' }}
                                </td>

                                <td class="p-4">
                                    {{ $reservation->customer->phone ?? 'N/A' }}<br>
                                    <span class="text-xs text-gray-500">
                                        {{ $reservation->customer->email ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    Room {{ $reservation->room->room_number ?? 'N/A' }}<br>
                                    <span class="text-xs text-gray-500">
                                        {{ $reservation->room->room_type ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="p-4">{{ $reservation->check_in_date }}</td>
                                <td class="p-4">{{ $reservation->check_out_date }}</td>

                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($reservation->status == 'Confirmed') bg-green-100 text-green-700
                                        @elseif($reservation->status == 'Checked In') bg-blue-100 text-blue-700
                                        @elseif($reservation->status == 'Cancelled') bg-red-100 text-red-700
                                        @elseif($reservation->status == 'Checked Out') bg-gray-200 text-gray-700
                                        @else bg-orange-100 text-orange-700
                                        @endif">
                                        {{ $reservation->status }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($reservation->payment_status == 'Paid') bg-green-100 text-green-700
                                        @elseif($reservation->payment_status == 'Partially Paid') bg-orange-100 text-orange-700
                                        @elseif($reservation->payment_status == 'Refunded') bg-purple-100 text-purple-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        {{ $reservation->payment_status }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('reservations.show', $reservation) }}"
                                           class="px-3 py-1 bg-gray-900 text-white rounded-lg text-xs font-semibold">
                                            View
                                        </a>

                                        @if($type === 'check-ins' && in_array($reservation->status, ['Pending', 'Confirmed']))
                                            <a href="{{ route('reservations.paymentCheckIn', $reservation) }}"
                                                class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold">
                                                Process Check-in
                                            </a>
                                        @endif

                                        @if(($type === 'check-outs' || $type === 'in-house') && $reservation->status === 'Checked In')
                                            <button
                                                type="button"
                                                onclick="openCheckoutModal('{{ route('reservations.checkOut', $reservation) }}')"
                                                class="px-3 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-semibold"
                                            >
                                                Check Out
                                            </button>
                                        @endif

                                        @if($type === 'check-ins' && $reservation->status === 'Checked In')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-semibold">
                                                Already Checked In
                                            </span>
                                        @endif

                                        @if($type === 'check-outs' && $reservation->status === 'Checked Out')
                                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold">
                                                Already Checked Out
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-500">
                                    No records found for this operation.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    <div id="checkoutModal" class="hidden fixed inset-0 bg-black/50 z-50 items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900">Confirm Guest Check-out</h3>
        <p class="text-gray-600 mt-2">
            Are you sure you want to check out this guest? The room will become available after check-out.
        </p>

        <form id="checkoutForm" method="POST" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('PATCH')

            <button type="button" onclick="closeCheckoutModal()" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold">
                Cancel
            </button>

            <button class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold">
                Confirm Check-out
            </button>
        </form>
    </div>
</div>

<script>
    function openCheckoutModal(actionUrl) {
        const modal = document.getElementById('checkoutModal');
        const form = document.getElementById('checkoutForm');

        form.action = actionUrl;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCheckoutModal() {
        const modal = document.getElementById('checkoutModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
</x-app-layout>