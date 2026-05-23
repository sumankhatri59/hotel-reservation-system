<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Hotel Reservation System
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Admin dashboard for managing rooms, guests, reservations and hotel operations.
                </p>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <span class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm">
                    Staff Panel
                </span>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Hero Section -->
            <div class="bg-gray-900 rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="p-8 md:p-10 flex flex-col md:flex-row justify-between gap-6">
                    <div>
                        <p class="text-gray-300 text-sm uppercase tracking-wide mb-2">
                            Welcome back
                        </p>
                        <h1 class="text-3xl md:text-4xl font-bold text-white">
                            Manage hotel reservations with confidence
                        </h1>
                        
                    </div>

                    <div class="bg-white/10 rounded-xl p-5 min-w-[240px]">
                        <p class="text-gray-300 text-sm">Logged in as</p>
                        <h3 class="text-white font-semibold text-lg mt-1">
                            {{ auth()->user()->name }}
                        </h3>
                        <p class="text-gray-400 text-sm mt-1">
                            Hotel Staff / Admin
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">

                <!-- Total Rooms -->
                <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Total Rooms</p>
                            <h3 class="text-3xl font-bold mt-2">{{ $totalRooms }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                            R
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">All registered hotel rooms</p>
                </div>

                <!-- Available Rooms -->
                <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Available Rooms</p>
                            <h3 class="text-3xl font-bold mt-2 text-green-600">{{ $availableRooms }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-green-700 font-bold">
                            A
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Ready for new reservations</p>
                </div>

                <!-- Active Reservations -->
                <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Active Reservations</p>
                            <h3 class="text-3xl font-bold mt-2 text-orange-600">{{ $activeReservations }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center text-orange-700 font-bold">
                            B
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Pending, confirmed or checked-in bookings</p>
                </div>

                <!-- Total Customers -->
                <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Total Customers</p>
                            <h3 class="text-3xl font-bold mt-2 text-purple-600">{{ $totalCustomers }}</h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center text-purple-700 font-bold">
                            G
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Guest records stored</p>
                </div>

                <!-- Revenue -->
                <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Revenue</p>
                            <h3 class="text-3xl font-bold mt-2 text-indigo-600">
                                ${{ number_format($totalRevenue, 2) }}
                            </h3>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                            $
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Confirmed, checked-in and checked-out bookings</p>
                </div>

            </div>

            <!-- Today's Hotel Operations -->
            <div class="bg-white rounded-2xl shadow p-6 mb-8">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Today's Hotel Operations</h3>
                        <p class="text-sm text-gray-500">Daily check-ins, check-outs and in-house guests</p>
                    </div>

                    <span class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm">
                        {{ now()->format('d M Y') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <!-- Today's Check-ins -->
                    <a href="{{ route('operations.index', 'check-ins') }}" class="block bg-blue-50 border border-blue-100 rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <p class="text-blue-700 font-semibold">Today's Check-ins</p>
                            <span class="text-xs bg-white text-blue-700 px-3 py-1 rounded-full font-semibold">
                                View List
                            </span>
                        </div>

                        <h4 class="text-3xl font-bold text-blue-700 mt-2">
                            {{ $todaysCheckIns->count() }}
                        </h4>

                        <p class="text-sm text-blue-600 mt-3">
                            Guests expected to arrive today.
                        </p>
                    </a>

                    <!-- Today's Check-outs -->
                    <a href="{{ route('operations.index', 'check-outs') }}" class="block bg-purple-50 border border-purple-100 rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <p class="text-purple-700 font-semibold">Today's Check-outs</p>
                            <span class="text-xs bg-white text-purple-700 px-3 py-1 rounded-full font-semibold">
                                View List
                            </span>
                        </div>

                        <h4 class="text-3xl font-bold text-purple-700 mt-2">
                            {{ $todaysCheckOuts->count() }}
                        </h4>

                        <p class="text-sm text-purple-600 mt-3">
                            Guests scheduled to depart today.
                        </p>
                    </a>

                    <!-- In-house Guests -->
                    <a href="{{ route('operations.index', 'in-house') }}" class="block bg-green-50 border border-green-100 rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <p class="text-green-700 font-semibold">In-house Guests</p>
                            <span class="text-xs bg-white text-green-700 px-3 py-1 rounded-full font-semibold">
                                View List
                            </span>
                        </div>

                        <h4 class="text-3xl font-bold text-green-700 mt-2">
                            {{ $currentGuests->count() }}
                        </h4>

                        <p class="text-sm text-green-600 mt-3">
                            Guests currently checked in.
                        </p>
                    </a>

                </div>
            </div>

            <!-- Main Dashboard Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Quick Actions -->
                <div class="lg:col-span-1 bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>

                    <div class="space-y-3">
                        <a href="{{ route('rooms.index') }}" class="block p-4 rounded-xl bg-gray-900 text-white hover:bg-gray-800">
                            <p class="font-semibold">Manage Rooms</p>
                            <p class="text-sm text-gray-300">Add, update and monitor rooms</p>
                        </a>

                        <a href="{{ route('reservations.index') }}" class="block p-4 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
                            <p class="font-semibold">Create Reservation</p>
                            <p class="text-sm text-blue-100">Book rooms for guests</p>
                        </a>

                        <a href="{{ route('customers.index') }}" class="block p-4 rounded-xl bg-white border border-gray-200 hover:bg-gray-50">
                            <p class="font-semibold text-gray-900">Manage Customers</p>
                            <p class="text-sm text-gray-500">View guest information</p>
                        </a>

                        <a href="{{ route('reports.index') }}" class="block p-4 rounded-xl bg-white border border-gray-200 hover:bg-gray-50">
                            <p class="font-semibold text-gray-900">View Reports</p>
                            <p class="text-sm text-gray-500">Revenue, rooms and reservation summary</p>
                        </a>
                        <a href="{{ route('activity-logs.index') }}" class="block p-4 rounded-xl bg-white border border-gray-200 hover:bg-gray-50">
                            <p class="font-semibold text-gray-900">Activity Logs</p>
                            <p class="text-sm text-gray-500">View staff actions and system audit trail</p>
                        </a>
                    </div>
                </div>

                <!-- Recent Reservations -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Recent Reservations</h3>
                        <span class="text-sm text-gray-500">Latest booking activity</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left bg-gray-100">
                                    <th class="p-3 rounded-l-lg">Guest</th>
                                    <th class="p-3">Room</th>
                                    <th class="p-3">Check-in</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 rounded-r-lg">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($recentReservations as $reservation)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3 font-semibold">
                                            {{ $reservation->customer->full_name ?? 'N/A' }}
                                        </td>

                                        <td class="p-3">
                                            Room {{ $reservation->room->room_number ?? 'N/A' }}
                                        </td>

                                        <td class="p-3">
                                            {{ $reservation->check_in_date }}
                                        </td>

                                        <td class="p-3">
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

                                        <td class="p-3 font-semibold">
                                            ${{ number_format($reservation->total_price, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="border-b">
                                        <td class="p-3 text-gray-500" colspan="5">
                                            No reservations yet. Add rooms and customers first, then create bookings.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Room Status -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Room Status Overview</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-5 rounded-xl bg-green-50 border border-green-100">
                            <p class="text-green-700 font-semibold">Available</p>
                            <h4 class="text-3xl font-bold text-green-700 mt-2">{{ $availableRooms }}</h4>
                        </div>

                        <div class="p-5 rounded-xl bg-orange-50 border border-orange-100">
                            <p class="text-orange-700 font-semibold">Booked</p>
                            <h4 class="text-3xl font-bold text-orange-700 mt-2">{{ $bookedRooms }}</h4>
                        </div>

                        <div class="p-5 rounded-xl bg-red-50 border border-red-100">
                            <p class="text-red-700 font-semibold">Maintenance</p>
                            <h4 class="text-3xl font-bold text-red-700 mt-2">{{ $maintenanceRooms }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Cloud Ready Notice -->
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Cloud Ready</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        This system is designed for AWS deployment using EC2 or Elastic Beanstalk for hosting, RDS for database storage, S3 for room images and CloudWatch for monitoring.
                    </p>

                    <div class="mt-5 space-y-2">
                        <span class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm">AWS EC2</span>
                        <span class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm">RDS</span>
                        <span class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm">S3</span>
                        <span class="inline-block px-3 py-1 bg-gray-100 rounded-full text-sm">CloudWatch</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>