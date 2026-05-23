<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Activity Logs</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Track important staff actions and hotel system activities.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Total Activities</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $logs->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Latest Activity</p>
                    <h3 class="text-xl font-bold mt-2">
                        {{ optional($logs->first())->created_at ? $logs->first()->created_at->timezone('Australia/Sydney')->format('d M Y') : 'No logs' }}
                    </h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">System Purpose</p>
                    <h3 class="text-xl font-bold mt-2">Audit Trail</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Search Activity Logs</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Search</label>
                        <input
                            type="text"
                            id="logSearch"
                            class="w-full border rounded-lg p-3"
                            placeholder="Search staff, action or description..."
                            onkeyup="filterLogs()"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Action Type</label>
                        <select id="actionFilter" class="w-full border rounded-lg p-3" onchange="filterLogs()">
                            <option value="">All Actions</option>
                            <option value="Reservation Created">Reservation Created</option>
                            <option value="Payment Processed">Payment Processed</option>
                            <option value="Guest Checked In">Guest Checked In</option>
                            <option value="Guest Checked Out">Guest Checked Out</option>
                            <option value="Reservation Cancelled">Reservation Cancelled</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button onclick="resetLogFilters()" class="w-full bg-gray-900 text-white px-4 py-3 rounded-lg font-semibold hover:bg-gray-800">
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-900 text-white text-left">
                            <th class="p-4">Date & Time</th>
                            <th class="p-4">Staff</th>
                            <th class="p-4">Action</th>
                            <th class="p-4">Description</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr class="border-b hover:bg-gray-50 log-row"
                                data-search="{{ strtolower(($log->user->name ?? 'system') . ' ' . $log->action . ' ' . $log->description) }}"
                                data-action="{{ $log->action }}"
                            >
                                <td class="p-4">
                                    {{ $log->created_at->timezone('Australia/Sydney')->format('d M Y, h:i A') }}
                                </td>

                                <td class="p-4 font-semibold">
                                    {{ $log->user->name ?? 'System' }}
                                </td>

                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($log->action == 'Payment Processed') bg-green-100 text-green-700
                                        @elseif($log->action == 'Guest Checked In') bg-blue-100 text-blue-700
                                        @elseif($log->action == 'Guest Checked Out') bg-purple-100 text-purple-700
                                        @elseif($log->action == 'Reservation Cancelled') bg-red-100 text-red-700
                                        @else bg-gray-100 text-gray-700
                                        @endif">
                                        {{ $log->action }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    {{ $log->description }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-gray-500">
                                    No activity logs recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        function filterLogs() {
            const searchValue = document.getElementById('logSearch').value.toLowerCase();
            const actionValue = document.getElementById('actionFilter').value;
            const rows = document.querySelectorAll('.log-row');

            rows.forEach(row => {
                const searchText = row.getAttribute('data-search');
                const actionText = row.getAttribute('data-action');

                const matchesSearch = searchText.includes(searchValue);
                const matchesAction = actionValue === '' || actionText === actionValue;

                row.style.display = matchesSearch && matchesAction ? '' : 'none';
            });
        }

        function resetLogFilters() {
            document.getElementById('logSearch').value = '';
            document.getElementById('actionFilter').value = '';
            filterLogs();
        }
    </script>
</x-app-layout>