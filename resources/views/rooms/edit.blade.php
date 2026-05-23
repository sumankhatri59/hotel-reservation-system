<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900">Edit Room</h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold mb-1">Room Number</label>
                        <input type="text" name="room_number" value="{{ $room->room_number }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Room Type</label>
                        <select name="room_type" class="w-full border rounded-lg p-3" required>
                            <option @selected($room->room_type == 'Single Room')>Single Room</option>
                            <option @selected($room->room_type == 'Double Room')>Double Room</option>
                            <option @selected($room->room_type == 'Deluxe Room')>Deluxe Room</option>
                            <option @selected($room->room_type == 'Executive Suite')>Executive Suite</option>
                            <option @selected($room->room_type == 'Family Room')>Family Room</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Price Per Night</label>
                        <input type="number" step="0.01" name="price_per_night" value="{{ $room->price_per_night }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Capacity</label>
                        <input type="number" name="capacity" min="1" value="{{ $room->capacity }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Status</label>
                        <select name="status" class="w-full border rounded-lg p-3" required>
                            <option @selected($room->status == 'Available')>Available</option>
                            <option @selected($room->status == 'Booked')>Booked</option>
                            <option @selected($room->status == 'Maintenance')>Maintenance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Change Room Image</label>
                        <input type="file" name="image" class="w-full border rounded-lg p-3">
                    </div>
                </div>

                @if($room->image_path)
                    <div class="mt-5">
                        <p class="font-semibold mb-2">Current Image</p>
                        <img src="{{ asset('storage/' . $room->image_path) }}" class="w-48 h-32 object-cover rounded-xl">
                    </div>
                @endif

                <div class="mt-5">
                    <label class="block font-semibold mb-1">Description</label>
                    <textarea name="description" rows="4" class="w-full border rounded-lg p-3">{{ $room->description }}</textarea>
                </div>

                <div class="mt-6">
                    <button class="bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800">
                        Update Room
                    </button>

                    <a href="{{ route('rooms.index') }}" class="ml-3 text-gray-600">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>