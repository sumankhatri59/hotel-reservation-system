<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900">Edit Customer</h2>
    </x-slot>

    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('customers.update', $customer) }}" method="POST" class="bg-white p-8 rounded-2xl shadow">
                @csrf
                @method('PUT')

                <h3 class="text-lg font-bold text-gray-900 mb-4">Customer Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold mb-1">Full Name</label>
                        <input type="text" name="full_name" value="{{ $customer->full_name }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Email</label>
                        <input type="email" name="email" value="{{ $customer->email }}" class="w-full border rounded-lg p-3" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ $customer->phone }}" class="w-full border rounded-lg p-3">
                    </div>

                    <div>
                        <label class="block font-semibold mb-1">Address</label>
                        <input type="text" name="address" value="{{ $customer->address }}" class="w-full border rounded-lg p-3">
                    </div>
                </div>

                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Identification Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block font-semibold mb-1">Identification Type</label>
                            <select name="id_type" id="id_type" class="w-full border rounded-lg p-3" required onchange="toggleIdentificationFields()">
                                <option value="">Select identification type</option>
                                <option value="Driver Licence" @selected($customer->id_type == 'Driver Licence')>Driver Licence / ID</option>
                                <option value="Passport" @selected($customer->id_type == 'Passport')>Passport</option>
                            </select>
                        </div>
                    </div>

                    <div id="license_fields" class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5 hidden">
                        <div>
                            <label class="block font-semibold mb-1">State</label>
                            <select name="license_state" class="w-full border rounded-lg p-3">
                                <option value="">Select State</option>
                                <option @selected($customer->license_state == 'NSW')>NSW</option>
                                <option @selected($customer->license_state == 'VIC')>VIC</option>
                                <option @selected($customer->license_state == 'QLD')>QLD</option>
                                <option @selected($customer->license_state == 'SA')>SA</option>
                                <option @selected($customer->license_state == 'WA')>WA</option>
                                <option @selected($customer->license_state == 'TAS')>TAS</option>
                                <option @selected($customer->license_state == 'ACT')>ACT</option>
                                <option @selected($customer->license_state == 'NT')>NT</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Licence Number</label>
                            <input type="text" name="license_number" value="{{ $customer->license_number }}" class="w-full border rounded-lg p-3">
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Card Number</label>
                            <input type="text" name="card_number" value="{{ $customer->card_number }}" class="w-full border rounded-lg p-3">
                        </div>
                    </div>

                    <div id="passport_fields" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5 hidden">
                        <div>
                            <label class="block font-semibold mb-1">Passport Number</label>
                            <input type="text" name="passport_number" value="{{ $customer->passport_number }}" class="w-full border rounded-lg p-3">
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <button class="bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800">
                        Update Customer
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

        document.addEventListener('DOMContentLoaded', toggleIdentificationFields);
    </script>
</x-app-layout>