<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Reservation Management</h2>
                <p class="text-sm text-gray-500 mt-1">Create, monitor and update hotel guest reservations.</p>
            </div>

            <a href="{{ route('reservations.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-700">
                Create Reservation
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

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Total Reservations</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $reservations->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Confirmed</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $reservations->where('status', 'Confirmed')->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Checked In</p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-2">{{ $reservations->where('status', 'Checked In')->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Revenue</p>
                    <h3 class="text-3xl font-bold text-purple-600 mt-2">${{ number_format($reservations->sum('total_price'), 2) }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Search & Filter Reservations</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Search Guest / Room</label>
                        <input
                            type="text"
                            id="reservationSearch"
                            class="w-full border rounded-lg p-3"
                            placeholder="Search by guest name or room..."
                            onkeyup="filterReservations()"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Reservation Status</label>
                        <select id="statusFilter" class="w-full border rounded-lg p-3" onchange="filterReservations()">
                            <option value="">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Checked In">Checked In</option>
                            <option value="Checked Out">Checked Out</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Payment Status</label>
                        <select id="paymentFilter" class="w-full border rounded-lg p-3" onchange="filterReservations()">
                            <option value="">All Payments</option>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partially Paid">Partially Paid</option>
                            <option value="Paid">Paid</option>
                            <option value="Refunded">Refunded</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="button"
                            onclick="resetReservationFilters()"
                            class="w-full bg-gray-900 text-white px-4 py-3 rounded-lg font-semibold hover:bg-gray-800"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-900 text-white text-left">
                            <th class="p-4">Guest</th>
                            <th class="p-4">Room</th>
                            <th class="p-4">Check-in</th>
                            <th class="p-4">Check-out</th>
                            <th class="p-4">Nights</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Payment</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr class="border-b hover:bg-gray-50 reservation-row"
                                data-search="{{ strtolower($reservation->customer->full_name . ' room ' . $reservation->room->room_number . ' ' . $reservation->room->room_type) }}"
                                data-status="{{ $reservation->status }}"
                                data-payment="{{ $reservation->payment_status }}">
                                <td class="p-4 font-bold">{{ $reservation->customer->full_name }}</td>
                                <td class="p-4">Room {{ $reservation->room->room_number }}<br>
                                    <span class="text-xs text-gray-500">{{ $reservation->room->room_type }}</span>
                                </td>
                                <td class="p-4">{{ $reservation->check_in_date }}</td>
                                <td class="p-4">{{ $reservation->check_out_date }}</td>
                                <td class="p-4">{{ $reservation->total_nights }}</td>
                                <td class="p-4">${{ number_format($reservation->total_price, 2) }}</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($reservation->payment_status == 'Paid') bg-green-100 text-green-700
                                        @elseif($reservation->payment_status == 'Partially Paid') bg-orange-100 text-orange-700
                                        @elseif($reservation->payment_status == 'Refunded') bg-purple-100 text-purple-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        {{ $reservation->payment_status }}
                                    </span>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Paid: ${{ number_format($reservation->amount_paid, 2) }}
                                    </p>
                                </td>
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
                                    <div class="flex flex-wrap gap-2">

                                        <a href="{{ route('reservations.show', $reservation) }}" class="px-3 py-1 bg-gray-900 text-white rounded-lg text-xs font-semibold">
                                            View
                                        </a>

                                        <a href="{{ route('reservations.edit', $reservation) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold">
                                            Edit
                                        </a>

                                        @if($reservation->status == 'Pending')
                                            <form action="{{ route('reservations.confirm', $reservation) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-semibold">
                                                    Confirm
                                                </button>
                                            </form>
                                        @endif

                                        @if(in_array($reservation->status, ['Pending', 'Confirmed']))
                                            <form action="{{ route('reservations.checkIn', $reservation) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-semibold">
                                                    Check In
                                                </button>
                                            </form>
                                        @endif

                                        @if($reservation->status == 'Checked In')
                                            <form action="{{ route('reservations.checkOut', $reservation) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="px-3 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-semibold">
                                                    Check Out
                                                </button>
                                            </form>
                                        @endif

                                        @if(!in_array($reservation->status, ['Checked Out', 'Cancelled']))
                                            <form action="{{ route('reservations.cancel', $reservation) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button onclick="return confirm('Cancel this reservation?')" class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-semibold">
                                                    Cancel
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('reservations.destroy', $reservation) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete this reservation permanently?')" class="px-3 py-1 bg-red-600 text-white rounded-lg text-xs font-semibold">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-8 text-center text-gray-500">
                                    No reservations created yet. Click “Create Reservation” to create the first booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
   <script>
    function filterReservations() {
        const searchValue = document.getElementById('reservationSearch').value.toLowerCase();
        const statusValue = document.getElementById('statusFilter').value;
        const paymentValue = document.getElementById('paymentFilter').value;

        const rows = document.querySelectorAll('.reservation-row');

        rows.forEach(row => {
            const searchText = row.getAttribute('data-search');
            const statusText = row.getAttribute('data-status');
            const paymentText = row.getAttribute('data-payment');

            const matchesSearch = searchText.includes(searchValue);
            const matchesStatus = statusValue === '' || statusText === statusValue;
            const matchesPayment = paymentValue === '' || paymentText === paymentValue;

            if (matchesSearch && matchesStatus && matchesPayment) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function resetReservationFilters() {
        document.getElementById('reservationSearch').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('paymentFilter').value = '';

        filterReservations();
    }
</script> 
</x-app-layout>