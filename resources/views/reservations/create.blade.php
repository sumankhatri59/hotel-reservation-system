<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900">Create New Reservation</h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-5">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('reservations.store') }}" method="POST" class="bg-white p-8 rounded-2xl shadow">
                @csrf

                <h3 class="text-lg font-bold text-gray-900 mb-4">Customer Selection</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold mb-1">Customer Option</label>
                        <select name="customer_option" id="customer_option" class="w-full border rounded-lg p-3" required onchange="toggleCustomerFields()">
                            <option value="existing" selected>Existing Customer</option>
                            <option value="new">Create New Customer</option>
                        </select>
                    </div>

                    <div id="existing_customer_box">
                        <label class="block font-semibold mb-1">Existing Customer</label>

                        <div class="relative">
                            <input
                                type="text"
                                id="customer_search_input"
                                class="w-full border rounded-lg p-3"
                                placeholder="Search customer by name or email..."
                                autocomplete="off"
                                onkeyup="searchCustomerList()"
                                onclick="showCustomerList()"
                            >

                            <input type="hidden" name="customer_id" id="customer_id">

                            <div
                                id="customer_results"
                                class="hidden absolute z-50 bg-white border border-gray-300 rounded-lg mt-1 w-full shadow-lg max-h-56 overflow-y-auto"
                            >
                                @foreach($customers as $customer)
                                    <div
                                        class="customer-option px-4 py-3 hover:bg-blue-50 cursor-pointer border-b"
                                        data-id="{{ $customer->id }}"
                                        data-name="{{ strtolower($customer->full_name . ' ' . $customer->email) }}"
                                        onclick="selectCustomer('{{ $customer->id }}', '{{ $customer->full_name }} - {{ $customer->email }}')"
                                    >
                                        <p class="font-semibold text-gray-900">{{ $customer->full_name }}</p>
                                        <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <p class="text-xs text-gray-500 mt-2">
                            Start typing to search an existing guest, or choose “Create New Customer” above.
                        </p>
                    </div>
                </div>

                <div id="new_customer_box" class="hidden mt-6 border-t pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">New Customer Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block font-semibold mb-1">Full Name</label>
                            <input type="text" name="new_full_name" class="w-full border rounded-lg p-3" placeholder="e.g. John Smith">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Email</label>
                            <input type="email" name="new_email" class="w-full border rounded-lg p-3" placeholder="e.g. guest@email.com">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Phone</label>
                            <input type="text" name="new_phone" class="w-full border rounded-lg p-3" placeholder="e.g. 0412345678">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Address</label>
                            <input type="text" name="new_address" class="w-full border rounded-lg p-3" placeholder="e.g. Newcastle, NSW">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block font-semibold mb-1">Identification Type</label>
                        <select name="new_id_type" id="new_id_type" class="w-full border rounded-lg p-3" onchange="toggleNewIdFields()">
                            <option value="">Select identification type</option>
                            <option value="Driver Licence">Driver Licence / ID</option>
                            <option value="Passport">Passport</option>
                        </select>
                    </div>

                    <div id="new_license_fields" class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5 hidden">
                        <div>
                            <label class="block font-semibold mb-1">State</label>
                            <select name="new_license_state" class="w-full border rounded-lg p-3">
                                <option value="">Select State</option>
                                <option>NSW</option>
                                <option>VIC</option>
                                <option>QLD</option>
                                <option>SA</option>
                                <option>WA</option>
                                <option>TAS</option>
                                <option>ACT</option>
                                <option>NT</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Licence Number</label>
                            <input type="text" name="new_license_number" class="w-full border rounded-lg p-3" placeholder="e.g. 12345678">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Card Number</label>
                            <input type="text" name="new_card_number" class="w-full border rounded-lg p-3" placeholder="e.g. D1234567">
                        </div>
                    </div>

                    <div id="new_passport_fields" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5 hidden">
                        <div>
                            <label class="block font-semibold mb-1">Passport Number</label>
                            <input type="text" name="new_passport_number" class="w-full border rounded-lg p-3" placeholder="e.g. P1234567">
                        </div>
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Reservation Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block font-semibold mb-1">Room</label>
                            <select name="room_id" id="room_id" class="w-full border rounded-lg p-3" required onchange="updateRoomPrice()">
                                <option value="">Select room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" data-price="{{ $room->price_per_night }}">
                                        Room {{ $room->room_number }} - {{ $room->room_type }} - ${{ number_format($room->price_per_night, 2) }} / night - {{ $room->status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Reservation Status</label>
                            <select name="status" class="w-full border rounded-lg p-3" required>
                                <option>Pending</option>
                                <option>Confirmed</option>
                                <option>Checked In</option>
                                <option>Checked Out</option>
                                <option>Cancelled</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Check-in Date</label>
                            <input type="date" name="check_in_date" id="check_in_date" class="w-full border rounded-lg p-3" required onchange="calculatePrice()">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Check-out Date</label>
                            <input type="date" name="check_out_date" id="check_out_date" class="w-full border rounded-lg p-3" required onchange="calculatePrice()">
                        </div>

                        <div class="bg-gray-100 rounded-xl p-4 md:col-span-2">
                            <p class="text-sm text-gray-500">Estimated Total</p>
                            <h3 id="price_preview" class="text-2xl font-bold text-gray-900 mt-1">$0.00</h3>
                            <p id="nights_preview" class="text-xs text-gray-500 mt-1">0 night(s)</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block font-semibold mb-1">Payment Method</label>
                            <select name="payment_method" class="w-full border rounded-lg p-3">
                                <option value="">Select payment method</option>
                                <option>Cash</option>
                                <option>Credit Card</option>
                                <option>Debit Card</option>
                                <option>Bank Transfer</option>
                                <option>Online Payment</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Payment Status</label>
                            <select name="payment_status" class="w-full border rounded-lg p-3" required>
                                <option>Unpaid</option>
                                <option>Partially Paid</option>
                                <option>Paid</option>
                                <option>Refunded</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Amount Paid</label>
                            <input type="number" step="0.01" name="amount_paid" class="w-full border rounded-lg p-3" placeholder="e.g. 200">
                        </div>
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <label class="block font-semibold mb-1">Special Request</label>
                    <textarea name="special_request" rows="4" class="w-full border rounded-lg p-3" placeholder="e.g. Late check-in, extra pillow, airport pickup"></textarea>
                </div>

                <div class="mt-6">
                    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                        Save Reservation
                    </button>

                    <a href="{{ route('reservations.index') }}" class="ml-3 text-gray-600">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

    <script>
        let selectedPrice = 0;

        function toggleCustomerFields() {
            const customerOption = document.getElementById('customer_option').value;
            const existingBox = document.getElementById('existing_customer_box');
            const newBox = document.getElementById('new_customer_box');

            if (customerOption === 'new') {
                existingBox.classList.add('hidden');
                newBox.classList.remove('hidden');
            } else {
                existingBox.classList.remove('hidden');
                newBox.classList.add('hidden');
            }
        }

        function showCustomerList() {
            const resultsBox = document.getElementById('customer_results');
            resultsBox.classList.remove('hidden');
        }

        function searchCustomerList() {
            const searchInput = document.getElementById('customer_search_input');
            const resultsBox = document.getElementById('customer_results');
            const options = document.querySelectorAll('.customer-option');

            const searchValue = searchInput.value.toLowerCase();

            resultsBox.classList.remove('hidden');

            options.forEach(option => {
                const customerText = option.getAttribute('data-name');

                if (customerText.includes(searchValue)) {
                    option.classList.remove('hidden');
                } else {
                    option.classList.add('hidden');
                }
            });
        }

        function selectCustomer(customerId, customerText) {
            document.getElementById('customer_id').value = customerId;
            document.getElementById('customer_search_input').value = customerText;
            document.getElementById('customer_results').classList.add('hidden');
        }

        document.addEventListener('click', function (event) {
            const searchInput = document.getElementById('customer_search_input');
            const resultsBox = document.getElementById('customer_results');

            if (!searchInput || !resultsBox) {
                return;
            }

            if (!searchInput.contains(event.target) && !resultsBox.contains(event.target)) {
                resultsBox.classList.add('hidden');
            }
        });

        function toggleNewIdFields() {
            const idType = document.getElementById('new_id_type').value;
            const licenseFields = document.getElementById('new_license_fields');
            const passportFields = document.getElementById('new_passport_fields');

            licenseFields.classList.add('hidden');
            passportFields.classList.add('hidden');

            if (idType === 'Driver Licence') {
                licenseFields.classList.remove('hidden');
            }

            if (idType === 'Passport') {
                passportFields.classList.remove('hidden');
            }
        }

        function updateRoomPrice() {
            const roomSelect = document.getElementById('room_id');
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            selectedPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            calculatePrice();
        }

        function calculatePrice() {
            const checkIn = document.getElementById('check_in_date').value;
            const checkOut = document.getElementById('check_out_date').value;

            if (!checkIn || !checkOut || selectedPrice <= 0) {
                document.getElementById('price_preview').innerText = '$0.00';
                document.getElementById('nights_preview').innerText = '0 night(s)';
                return;
            }

            const start = new Date(checkIn);
            const end = new Date(checkOut);
            const diffTime = end - start;
            const nights = diffTime / (1000 * 60 * 60 * 24);

            if (nights > 0) {
                const total = nights * selectedPrice;
                document.getElementById('price_preview').innerText = '$' + total.toFixed(2);
                document.getElementById('nights_preview').innerText = nights + ' night(s)';
            } else {
                document.getElementById('price_preview').innerText = '$0.00';
                document.getElementById('nights_preview').innerText = '0 night(s)';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            toggleCustomerFields();
            toggleNewIdFields();
        });
    </script>
</x-app-layout>