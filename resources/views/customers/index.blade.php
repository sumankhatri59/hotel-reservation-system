<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-900">Customer Management</h2>
                <p class="text-sm text-gray-500 mt-1">Manage guest profiles, contact details and identification records.</p>
            </div>

            <a href="{{ route('customers.create') }}" class="bg-gray-900 text-white px-5 py-2 rounded-lg font-semibold hover:bg-gray-800">
                Add Customer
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
                    <p class="text-gray-500 text-sm">Total Customers</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $customers->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Profiles with Phone</p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-2">{{ $customers->whereNotNull('phone')->count() }}</h3>
                </div>

                <div class="bg-white rounded-2xl shadow p-5">
                    <p class="text-gray-500 text-sm">Profiles with ID</p>
                    <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $customers->whereNotNull('id_number')->count() }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-5 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Search & Filter Customers</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Search Customer</label>
                        <input
                            type="text"
                            id="customerSearch"
                            class="w-full border rounded-lg p-3"
                            placeholder="Search by name, email or phone..."
                            onkeyup="filterCustomers()"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Identification Type</label>
                        <select id="idTypeFilter" class="w-full border rounded-lg p-3" onchange="filterCustomers()">
                            <option value="">All Types</option>
                            <option value="Driver Licence">Driver Licence / ID</option>
                            <option value="Passport">Passport</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">State</label>
                        <select id="stateFilter" class="w-full border rounded-lg p-3" onchange="filterCustomers()">
                            <option value="">All States</option>
                            <option value="NSW">NSW</option>
                            <option value="VIC">VIC</option>
                            <option value="QLD">QLD</option>
                            <option value="SA">SA</option>
                            <option value="WA">WA</option>
                            <option value="TAS">TAS</option>
                            <option value="ACT">ACT</option>
                            <option value="NT">NT</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="button"
                            onclick="resetCustomerFilters()"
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
                            <th class="p-4">Guest Name</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Phone</th>
                            <th class="p-4">Address</th>
                            <th class="p-4">Identification</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)
                            <tr class="border-b hover:bg-gray-50 customer-row"
                                data-search="{{ strtolower($customer->full_name . ' ' . $customer->email . ' ' . ($customer->phone ?? '') . ' ' . ($customer->address ?? '')) }}"
                                data-id-type="{{ $customer->id_type }}"
                                data-state="{{ $customer->license_state }}">
                                <td class="p-4 font-bold">{{ $customer->full_name }}</td>
                                <td class="p-4">{{ $customer->email }}</td>
                                <td class="p-4">{{ $customer->phone ?? 'N/A' }}</td>
                                <td class="p-4">{{ $customer->address ?? 'N/A' }}</td>
                                <td class="p-4">
                                    @if($customer->id_type == 'Driver Licence')
                                        <span class="font-semibold">Driver Licence</span><br>
                                        <span class="text-xs text-gray-500">
                                            {{ $customer->license_state }} | Licence: {{ $customer->license_number }} | Card: {{ $customer->card_number }}
                                        </span>
                                    @elseif($customer->id_type == 'Passport')
                                        <span class="font-semibold">Passport</span><br>
                                        <span class="text-xs text-gray-500">
                                            Passport No: {{ $customer->passport_number }}
                                        </span>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="p-4">
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-blue-600 font-semibold">Edit</a>

                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Delete this customer?')" class="text-red-600 font-semibold ml-3">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-gray-500">
                                    No customers added yet. Click “Add Customer” to create the first guest profile.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    <script>
    function filterCustomers() {
        const searchValue = document.getElementById('customerSearch').value.toLowerCase();
        const idTypeValue = document.getElementById('idTypeFilter').value;
        const stateValue = document.getElementById('stateFilter').value;

        const rows = document.querySelectorAll('.customer-row');

        rows.forEach(row => {
            const searchText = row.getAttribute('data-search');
            const idTypeText = row.getAttribute('data-id-type');
            const stateText = row.getAttribute('data-state');

            const matchesSearch = searchText.includes(searchValue);
            const matchesIdType = idTypeValue === '' || idTypeText === idTypeValue;
            const matchesState = stateValue === '' || stateText === stateValue;

            if (matchesSearch && matchesIdType && matchesState) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function resetCustomerFilters() {
        document.getElementById('customerSearch').value = '';
        document.getElementById('idTypeFilter').value = '';
        document.getElementById('stateFilter').value = '';

        filterCustomers();
    }
</script>
</x-app-layout>