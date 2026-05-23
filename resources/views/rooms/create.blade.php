<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900">Add New Room</h2>
        <p class="text-sm text-gray-500 mt-1">Create a new hotel room with pricing, capacity and availability details.</p>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow">
                @csrf

                <h3 class="text-lg font-bold text-gray-900 mb-4">Room Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold mb-1">Room Number</label>
                        <input
                            type="text"
                            name="room_number"
                            class="w-full border rounded-lg p-3"
                            required
                            placeholder="e.g. 101"
                            value="{{ old('room_number') }}"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Room Type</label>
                        <select name="room_type" class="w-full border rounded-lg p-3" required>
                            <option value="">Select room type</option>
                            <option value="Single Room" @selected(old('room_type') == 'Single Room')>Single Room</option>
                            <option value="Double Room" @selected(old('room_type') == 'Double Room')>Double Room</option>
                            <option value="Deluxe Room" @selected(old('room_type') == 'Deluxe Room')>Deluxe Room</option>
                            <option value="Executive Suite" @selected(old('room_type') == 'Executive Suite')>Executive Suite</option>
                            <option value="Family Room" @selected(old('room_type') == 'Family Room')>Family Room</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Capacity</label>
                        <input
                            type="number"
                            name="capacity"
                            class="w-full border rounded-lg p-3"
                            required
                            min="1"
                            placeholder="e.g. 2"
                            value="{{ old('capacity') }}"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Price Per Night</label>
                        <input
                            type="number"
                            step="0.01"
                            name="price_per_night"
                            class="w-full border rounded-lg p-3"
                            required
                            placeholder="e.g. 165"
                            value="{{ old('price_per_night') }}"
                        >
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Room Status</label>
                        <select name="status" class="w-full border rounded-lg p-3" required>
                            <option value="Available" @selected(old('status') == 'Available')>Available</option>
                            <option value="Booked" @selected(old('status') == 'Booked')>Booked</option>
                            <option value="Maintenance" @selected(old('status') == 'Maintenance')>Maintenance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Room Image</label>
                        <input
                            type="file"
                            name="image"
                            class="w-full border rounded-lg p-3"
                            accept="image/*"
                        >
                    </div>
                </div>

                <div class="mt-5">
                    <label class="block font-semibold mb-1">Description</label>
                    <textarea
                        name="description"
                        rows="4"
                        class="w-full border rounded-lg p-3"
                        placeholder="e.g. Comfortable single room with private bathroom, Wi-Fi and city view."
                    >{{ old('description') }}</textarea>
                </div>

                <div class="mt-6">
                    <button class="bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800">
                        Save Room
                    </button>

                    <a href="{{ route('rooms.index') }}" class="ml-3 text-gray-600">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>