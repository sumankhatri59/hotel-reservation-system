<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Room Management</h2>
                <p class="text-sm text-gray-500 mt-1">Manage room details, pricing, capacity and availability status.</p>
            </div>

            <a href="{{ route('rooms.create') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                Add Room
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
                    <p class="text-gray-500 text-sm">Total Rooms</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $rooms->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Available</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $rooms->where('status', 'Available')->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Booked / Maintenance</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">{{ $rooms->whereIn('status', ['Booked', 'Maintenance'])->count() }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Search & Filter Rooms</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Search Room</label>
                        <input
                            type="text"
                            id="roomSearch"
                            class="w-full border rounded-lg p-3"
                            placeholder="Search by room number or type..."
                            onkeyup="filterRooms()"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Room Status</label>
                        <select id="roomStatusFilter" class="w-full border rounded-lg p-3" onchange="filterRooms()">
                            <option value="">All Status</option>
                            <option value="Available">Available</option>
                            <option value="Booked">Booked</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Room Type</label>
                        <select id="roomTypeFilter" class="w-full border rounded-lg p-3" onchange="filterRooms()">
                            <option value="">All Types</option>
                            <option value="Single Room">Single Room</option>
                            <option value="Double Room">Double Room</option>
                            <option value="Deluxe Room">Deluxe Room</option>
                            <option value="Executive Suite">Executive Suite</option>
                            <option value="Family Room">Family Room</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="button"
                            onclick="resetRoomFilters()"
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
                            <th class="p-4">Image</th>
                            <th class="p-4">Room</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Capacity</th>
                            <th class="p-4">Price/Night</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rooms as $room)
                            <tr class="border-b hover:bg-gray-50 room-row"
                                data-search="{{ strtolower('room ' . $room->room_number . ' ' . $room->room_type . ' ' . $room->capacity) }}"
                                data-status="{{ $room->status }}"
                                data-type="{{ $room->room_type }}">
                                <td class="p-4">
                                    @if($room->image_path)
                                        <img src="{{ asset('storage/' . $room->image_path) }}" class="w-20 h-14 object-cover rounded-lg">
                                    @else
                                        <div class="w-20 h-14 bg-gray-200 rounded-lg flex items-center justify-center text-xs text-gray-500">
                                            No Image
                                        </div>
                                    @endif
                                </td>

                                <td class="p-4 font-bold">Room {{ $room->room_number }}</td>
                                <td class="p-4">{{ $room->room_type }}</td>
                                <td class="p-4">{{ $room->capacity }} Guest(s)</td>
                                <td class="p-4">${{ number_format($room->price_per_night, 2) }}</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($room->status == 'Available') bg-green-100 text-green-700
                                        @elseif($room->status == 'Booked') bg-orange-100 text-orange-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        {{ $room->status }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    <a href="{{ route('rooms.edit', $room) }}" class="text-blue-600 font-semibold">Edit</a>

                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Delete this room?')" class="text-red-600 font-semibold ml-3">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-500">
                                    No rooms added yet. Click “Add Room” to register the first room.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    <script>
    function filterRooms() {
        const searchValue = document.getElementById('roomSearch').value.toLowerCase();
        const statusValue = document.getElementById('roomStatusFilter').value;
        const typeValue = document.getElementById('roomTypeFilter').value;

        const rows = document.querySelectorAll('.room-row');

        rows.forEach(row => {
            const searchText = row.getAttribute('data-search');
            const statusText = row.getAttribute('data-status');
            const typeText = row.getAttribute('data-type');

            const matchesSearch = searchText.includes(searchValue);
            const matchesStatus = statusValue === '' || statusText === statusValue;
            const matchesType = typeValue === '' || typeText === typeValue;

            if (matchesSearch && matchesStatus && matchesType) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function resetRoomFilters() {
        document.getElementById('roomSearch').value = '';
        document.getElementById('roomStatusFilter').value = '';
        document.getElementById('roomTypeFilter').value = '';

        filterRooms();
    }
</script>
</x-app-layout>