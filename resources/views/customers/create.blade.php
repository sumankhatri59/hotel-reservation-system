<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900">Add New Customer</h2>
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

            <form action="{{ route('customers.store') }}" method="POST" class="bg-white p-8 rounded-2xl shadow">
                @csrf

                <h3 class="text-lg font-bold text-gray-900 mb-4">Customer Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold mb-1">Full Name</label>
                        <input type="text" name="full_name" class="w-full border rounded-lg p-3" required placeholder="e.g. Anup Sharma">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Email</label>
                        <input type="email" name="email" class="w-full border rounded-lg p-3" required placeholder="e.g. guest@email.com">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Phone</label>
                        <input type="text" name="phone" class="w-full border rounded-lg p-3" placeholder="e.g. 0412345678">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Address</label>
                        <input type="text" name="address" class="w-full border rounded-lg p-3" placeholder="e.g. Newcastle, NSW">
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Identification Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block font-semibold mb-1">Identification Type</label>
                            <select name="id_type" id="id_type" class="w-full border rounded-lg p-3" required onchange="toggleIdentificationFields()">
                                <option value="">Select identification type</option>
                                <option value="Driver Licence">Driver Licence / ID</option>
                                <option value="Passport">Passport</option>
                            </select>
                        </div>
                    </div>

                    <div id="license_fields" class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5 hidden">
                        <div>
                            <label class="block font-semibold mb-1">State</label>
                            <select name="license_state" class="w-full border rounded-lg p-3">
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
                            <input type="text" name="license_number" class="w-full border rounded-lg p-3" placeholder="e.g. 12345678">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Card Number</label>
                            <input type="text" name="card_number" class="w-full border rounded-lg p-3" placeholder="e.g. D1234567">
                        </div>
                    </div>

                    <div id="passport_fields" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5 hidden">
                        <div>
                            <label class="block font-semibold mb-1">Passport Number</label>
                            <input type="text" name="passport_number" class="w-full border rounded-lg p-3" placeholder="e.g. P1234567">
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button class="bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800">
                        Save Customer
                    </button>

                    <a href="{{ route('customers.index') }}" class="ml-3 text-gray-600">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

    <script>
        function toggleIdentificationFields() {
            const idType = document.getElementById('id_type').value;
            const licenseFields = document.getElementById('license_fields');
            const passportFields = document.getElementById('passport_fields');

            licenseFields.classList.add('hidden');
            passportFields.classList.add('hidden');

            if (idType === 'Driver Licence') {
                licenseFields.classList.remove('hidden');
            }

            if (idType === 'Passport') {
                passportFields.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>