<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Reports & Finance Summary</h2>
                <p class="text-sm text-gray-500 mt-1">
                    View hotel performance, reservation status, revenue and printable reports.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Finance Overview -->
            <div class="bg-gray-900 rounded-2xl shadow-lg p-8 mb-8">
                <div class="flex flex-col lg:flex-row justify-between gap-6">

                    <div class="lg:w-1/3">
                        <p class="text-gray-300 text-sm uppercase tracking-wide">Finance Overview</p>
                        <h3 class="text-4xl font-bold text-white mt-3">
                            ${{ number_format($totalRevenue, 2) }}
                        </h3>
                        <p class="text-gray-300 mt-3">
                            Total revenue received from reservations.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:w-2/3">
                        <div class="bg-white/10 rounded-xl p-5">
                            <p class="text-gray-300 text-sm">Booking Value</p>
                            <h4 class="text-2xl font-bold text-white mt-2">
                                ${{ number_format($bookingValue, 2) }}
                            </h4>
                            <p class="text-gray-400 text-xs mt-2">Total reservation value</p>
                        </div>

                        <div class="bg-white/10 rounded-xl p-5">
                            <p class="text-gray-300 text-sm">Collected Revenue</p>
                            <h4 class="text-2xl font-bold text-white mt-2">
                                ${{ number_format($totalRevenue, 2) }}
                            </h4>
                            <p class="text-gray-400 text-xs mt-2">Amount already paid</p>
                        </div>

                        <div class="bg-white/10 rounded-xl p-5">
                            <p class="text-gray-300 text-sm">Balance Due</p>
                            <h4 class="text-2xl font-bold text-white mt-2">
                                ${{ number_format($balanceDue, 2) }}
                            </h4>
                            <p class="text-gray-400 text-xs mt-2">Outstanding amount</p>
                        </div>
                    </div>

                </div>
            </div>
            <!-- Custom Date Range Report -->
            <div class="bg-white rounded-2xl shadow p-6 mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Custom Date Range Report</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Generate reservation reports for a selected period and export them as PDF or Excel-compatible CSV.
                        </p>
                    </div>

                    <span class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold">
                        Advanced Reporting
                    </span>
                </div>

                <form id="customReportForm" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">From Date</label>
                        <input
                            type="date"
                            name="from_date"
                            id="from_date"
                            class="w-full border rounded-lg p-3"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">To Date</label>
                        <input
                            type="date"
                            name="to_date"
                            id="to_date"
                            class="w-full border rounded-lg p-3"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Report Type</label>
                        <select name="report_type" id="report_type" class="w-full border rounded-lg p-3" required>
                            <option value="check_in">Arrivals by Check-in Date</option>
                            <option value="check_out">Departures by Check-out Date</option>
                            <option value="created">Reservations Created</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="button"
                            onclick="submitCustomReport('print')"
                            class="w-full bg-gray-900 text-white px-4 py-3 rounded-lg font-semibold hover:bg-gray-800"
                        >
                            Print / PDF
                        </button>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="button"
                            onclick="submitCustomReport('export')"
                            class="w-full bg-green-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-green-700"
                        >
                            Excel CSV
                        </button>
                    </div>
                </form>
            </div>
            <!-- Printable and Excel Reports -->
            <div class="bg-white rounded-2xl shadow p-6 mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Printable & Excel Reports</h3>
                        
                    </div>

                    <span class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold">
                        
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    <!-- Customer List -->
                    <div class="border border-gray-200 rounded-2xl p-5 hover:shadow-md transition">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold mb-4">
                                    C
                                </div>
                                <h4 class="font-bold text-lg text-gray-900">Customer List</h4>
                                <p class="text-sm text-gray-500 mt-2">
                                    Complete guest/customer records including contact and identification details.
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('reports.customers.print') }}" target="_blank"
                               class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800">
                                Print / PDF
                            </a>

                            <a href="{{ route('reports.customers.export') }}"
                               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                                Excel CSV
                            </a>
                        </div>
                    </div>

                    <!-- Today's Arrivals -->
                    <div class="border border-gray-200 rounded-2xl p-5 hover:shadow-md transition">
                        <div class="w-12 h-12 rounded-xl bg-green-100 text-green-700 flex items-center justify-center font-bold mb-4">
                            A
                        </div>

                        <h4 class="font-bold text-lg text-gray-900">Today's Arrivals</h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Guests scheduled to arrive and check in today.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('reports.arrivals.print') }}" target="_blank"
                               class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800">
                                Print / PDF
                            </a>

                            <a href="{{ route('reports.arrivals.export') }}"
                               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                                Excel CSV
                            </a>
                        </div>
                    </div>

                    <!-- Today's Departures -->
                    <div class="border border-gray-200 rounded-2xl p-5 hover:shadow-md transition">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold mb-4">
                            D
                        </div>

                        <h4 class="font-bold text-lg text-gray-900">Today's Departures</h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Guests scheduled to check out today.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('reports.departures.print') }}" target="_blank"
                               class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800">
                                Print / PDF
                            </a>

                            <a href="{{ route('reports.departures.export') }}"
                               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                                Excel CSV
                            </a>
                        </div>
                    </div>

                    <!-- In-house Guests -->
                    <div class="border border-gray-200 rounded-2xl p-5 hover:shadow-md transition">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center font-bold mb-4">
                            I
                        </div>

                        <h4 class="font-bold text-lg text-gray-900">In-house Guests</h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Guests currently checked in and staying at the hotel.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('reports.inHouse.print') }}" target="_blank"
                               class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800">
                                Print / PDF
                            </a>

                            <a href="{{ route('reports.inHouse.export') }}"
                               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                                Excel CSV
                            </a>
                        </div>
                    </div>

                    <!-- All Reservations -->
                    <div class="border border-gray-200 rounded-2xl p-5 hover:shadow-md transition">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold mb-4">
                            R
                        </div>

                        <h4 class="font-bold text-lg text-gray-900">All Reservations</h4>
                        <p class="text-sm text-gray-500 mt-2">
                            Complete booking list with reservation, room and payment details.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('reports.reservations.print') }}" target="_blank"
                               class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-800">
                                Print / PDF
                            </a>

                            <a href="{{ route('reports.reservations.export') }}"
                               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700">
                                Excel CSV
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Total Reservations</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalReservations }}</h3>
                    <p class="text-xs text-gray-400 mt-3">All booking records</p>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Total Customers</p>
                    <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $totalCustomers }}</h3>
                    <p class="text-xs text-gray-400 mt-3">Guest profiles</p>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Booked Rooms</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">{{ $bookedRooms }}</h3>
                    <p class="text-xs text-gray-400 mt-3">Currently unavailable</p>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Available Rooms</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $availableRooms }}</h3>
                    <p class="text-xs text-gray-400 mt-3">Ready for booking</p>
                </div>
            </div>

            <!-- Detailed Report Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Reservation Status -->
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Reservation Status</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between bg-orange-50 p-3 rounded-lg">
                            <span class="font-semibold text-orange-700">Pending</span>
                            <span class="font-bold">{{ $pendingReservations }}</span>
                        </div>

                        <div class="flex justify-between bg-green-50 p-3 rounded-lg">
                            <span class="font-semibold text-green-700">Confirmed</span>
                            <span class="font-bold">{{ $confirmedReservations }}</span>
                        </div>

                        <div class="flex justify-between bg-blue-50 p-3 rounded-lg">
                            <span class="font-semibold text-blue-700">Checked In</span>
                            <span class="font-bold">{{ $checkedInReservations }}</span>
                        </div>

                        <div class="flex justify-between bg-gray-100 p-3 rounded-lg">
                            <span class="font-semibold text-gray-700">Checked Out</span>
                            <span class="font-bold">{{ $checkedOutReservations }}</span>
                        </div>

                        <div class="flex justify-between bg-red-50 p-3 rounded-lg">
                            <span class="font-semibold text-red-700">Cancelled</span>
                            <span class="font-bold">{{ $cancelledReservations }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Status</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between bg-green-50 p-3 rounded-lg">
                            <span class="font-semibold text-green-700">Paid</span>
                            <span class="font-bold">{{ $paidReservations }}</span>
                        </div>

                        <div class="flex justify-between bg-orange-50 p-3 rounded-lg">
                            <span class="font-semibold text-orange-700">Partially Paid</span>
                            <span class="font-bold">{{ $partialReservations }}</span>
                        </div>

                        <div class="flex justify-between bg-red-50 p-3 rounded-lg">
                            <span class="font-semibold text-red-700">Unpaid</span>
                            <span class="font-bold">{{ $unpaidReservations }}</span>
                        </div>

                        <div class="bg-gray-900 text-white rounded-xl p-4 mt-4">
                            <p class="text-sm text-gray-300">Collected Revenue</p>
                            <h4 class="text-2xl font-bold mt-1">
                                ${{ number_format($totalRevenue, 2) }}
                            </h4>
                        </div>
                    </div>
                </div>

                <!-- Room Status -->
                <div class="bg-white rounded-2xl shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Room Status</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between bg-green-50 p-3 rounded-lg">
                            <span class="font-semibold text-green-700">Available</span>
                            <span class="font-bold">{{ $availableRooms }}</span>
                        </div>

                        <div class="flex justify-between bg-orange-50 p-3 rounded-lg">
                            <span class="font-semibold text-orange-700">Booked</span>
                            <span class="font-bold">{{ $bookedRooms }}</span>
                        </div>

                        <div class="flex justify-between bg-red-50 p-3 rounded-lg">
                            <span class="font-semibold text-red-700">Maintenance</span>
                            <span class="font-bold">{{ $maintenanceRooms }}</span>
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 mt-4">
                            <p class="text-sm text-gray-500">Total Rooms</p>
                            <h4 class="text-2xl font-bold mt-1">{{ $totalRooms }}</h4>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <script>
    function submitCustomReport(actionType) {
        const fromDate = document.getElementById('from_date').value;
        const toDate = document.getElementById('to_date').value;
        const reportType = document.getElementById('report_type').value;

        if (!fromDate || !toDate || !reportType) {
            alert('Please select from date, to date and report type.');
            return;
        }

        const queryString = new URLSearchParams({
            from_date: fromDate,
            to_date: toDate,
            report_type: reportType
        }).toString();

        if (actionType === 'print') {
            window.open("{{ route('reports.customDateRange.print') }}?" + queryString, '_blank');
        }

        if (actionType === 'export') {
            window.location.href = "{{ route('reports.customDateRange.export') }}?" + queryString;
        }
    }
</script>
</x-app-layout>