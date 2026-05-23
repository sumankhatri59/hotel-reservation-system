<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|max:30',
            'address' => 'nullable|max:255',
            'id_type' => 'required|in:Driver Licence,Passport',

            'license_state' => 'required_if:id_type,Driver Licence|nullable|max:50',
            'license_number' => 'required_if:id_type,Driver Licence|nullable|max:100',
            'card_number' => 'required_if:id_type,Driver Licence|nullable|max:100',

            'passport_number' => 'required_if:id_type,Passport|nullable|max:100',
        ]);

        Customer::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'id_type' => $request->id_type,

            'license_state' => $request->id_type === 'Driver Licence' ? $request->license_state : null,
            'license_number' => $request->id_type === 'Driver Licence' ? $request->license_number : null,
            'card_number' => $request->id_type === 'Driver Licence' ? $request->card_number : null,

            'passport_number' => $request->id_type === 'Passport' ? $request->passport_number : null,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'full_name' => 'required|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|max:30',
            'address' => 'nullable|max:255',
            'id_type' => 'required|in:Driver Licence,Passport',

            'license_state' => 'required_if:id_type,Driver Licence|nullable|max:50',
            'license_number' => 'required_if:id_type,Driver Licence|nullable|max:100',
            'card_number' => 'required_if:id_type,Driver Licence|nullable|max:100',

            'passport_number' => 'required_if:id_type,Passport|nullable|max:100',
        ]);

        $customer->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'id_type' => $request->id_type,

            'license_state' => $request->id_type === 'Driver Licence' ? $request->license_state : null,
            'license_number' => $request->id_type === 'Driver Licence' ? $request->license_number : null,
            'card_number' => $request->id_type === 'Driver Licence' ? $request->card_number : null,

            'passport_number' => $request->id_type === 'Passport' ? $request->passport_number : null,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}