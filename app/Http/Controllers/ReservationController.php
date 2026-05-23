<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['customer', 'room'])->latest()->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $customers = Customer::orderBy('full_name')->get();
        $rooms = Room::orderBy('room_number')->get();

        return view('reservations.create', compact('customers', 'rooms'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['customer', 'room']);

        $balanceDue = max($reservation->total_price - $reservation->amount_paid, 0);

        return view('reservations.show', compact('reservation', 'balanceDue'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_option' => 'required|in:existing,new',

            'customer_id' => 'required_if:customer_option,existing|nullable|exists:customers,id',

            'new_full_name' => 'required_if:customer_option,new|nullable|max:255',
            'new_email' => 'required_if:customer_option,new|nullable|email|unique:customers,email',
            'new_phone' => 'nullable|max:30',
            'new_address' => 'nullable|max:255',
            'new_id_type' => 'required_if:customer_option,new|nullable|in:Driver Licence,Passport',

            'new_license_state' => 'required_if:new_id_type,Driver Licence|nullable|max:50',
            'new_license_number' => 'required_if:new_id_type,Driver Licence|nullable|max:100',
            'new_card_number' => 'required_if:new_id_type,Driver Licence|nullable|max:100',
            'new_passport_number' => 'required_if:new_id_type,Passport|nullable|max:100',

            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'status' => 'required',
            'special_request' => 'nullable',

            'payment_method' => 'nullable',
            'payment_status' => 'required',
            'amount_paid' => 'nullable|numeric|min:0',
        ]);

        if ($request->customer_option === 'new') {
            $customer = Customer::create([
                'full_name' => $request->new_full_name,
                'email' => $request->new_email,
                'phone' => $request->new_phone,
                'address' => $request->new_address,
                'id_type' => $request->new_id_type,

                'license_state' => $request->new_id_type === 'Driver Licence' ? $request->new_license_state : null,
                'license_number' => $request->new_id_type === 'Driver Licence' ? $request->new_license_number : null,
                'card_number' => $request->new_id_type === 'Driver Licence' ? $request->new_card_number : null,

                'passport_number' => $request->new_id_type === 'Passport' ? $request->new_passport_number : null,
            ]);

            $customerId = $customer->id;
        } else {
            $customerId = $request->customer_id;
        }

        $room = Room::findOrFail($request->room_id);

        $overlappingReservation = Reservation::where('room_id', $request->room_id)
            ->whereIn('status', ['Pending', 'Confirmed', 'Checked In'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
                    ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('check_in_date', '<=', $request->check_in_date)
                            ->where('check_out_date', '>=', $request->check_out_date);
                    });
            })
            ->exists();

        if ($overlappingReservation) {
            return back()
                ->withInput()
                ->withErrors(['room_id' => 'This room is already reserved for the selected dates. Please choose another room or different dates.']);
        }

        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);

        $totalNights = $checkIn->diffInDays($checkOut);
        $totalPrice = $totalNights * $room->price_per_night;

        $reservation = Reservation::create([
            
            'customer_id' => $customerId,
            'room_id' => $request->room_id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_nights' => $totalNights,
            'total_price' => $totalPrice,
            'status' => $request->status,
            'special_request' => $request->special_request,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_status,
            'amount_paid' => $request->amount_paid ?? 0,
        ]);
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Reservation Created',
            'description' => 'Reservation created for ' . ($reservation->customer->full_name ?? 'guest') . ' in Room ' . ($reservation->room->room_number ?? 'N/A') . '.',
        ]);
        if (in_array($request->status, ['Confirmed', 'Checked In'])) {
            $room->update(['status' => 'Booked']);
        }

        if (in_array($request->status, ['Checked Out', 'Cancelled'])) {
            $room->update(['status' => 'Available']);
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function edit(Reservation $reservation)
    {
        $customers = Customer::orderBy('full_name')->get();
        $rooms = Room::orderBy('room_number')->get();

        return view('reservations.edit', compact('reservation', 'customers', 'rooms'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'status' => 'required',
            'special_request' => 'nullable',

            'payment_method' => 'nullable',
            'payment_status' => 'required',
            'amount_paid' => 'nullable|numeric|min:0',
        ]);

        $oldRoom = $reservation->room;
        $newRoom = Room::findOrFail($request->room_id);

        $overlappingReservation = Reservation::where('room_id', $request->room_id)
            ->where('id', '!=', $reservation->id)
            ->whereIn('status', ['Pending', 'Confirmed', 'Checked In'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
                    ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('check_in_date', '<=', $request->check_in_date)
                            ->where('check_out_date', '>=', $request->check_out_date);
                    });
            })
            ->exists();

        if ($overlappingReservation) {
            return back()
                ->withInput()
                ->withErrors(['room_id' => 'This room is already reserved for the selected dates. Please choose another room or different dates.']);
        }

        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);

        $totalNights = $checkIn->diffInDays($checkOut);
        $totalPrice = $totalNights * $newRoom->price_per_night;

        $reservation->update([
            'customer_id' => $request->customer_id,
            'room_id' => $request->room_id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_nights' => $totalNights,
            'total_price' => $totalPrice,
            'status' => $request->status,
            'special_request' => $request->special_request,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_status,
            'amount_paid' => $request->amount_paid ?? 0,
        ]);

        if ($oldRoom && $oldRoom->id !== $newRoom->id) {
            $oldRoom->update(['status' => 'Available']);
        }

        if (in_array($request->status, ['Confirmed', 'Checked In'])) {
            $newRoom->update(['status' => 'Booked']);
        }

        if (in_array($request->status, ['Checked Out', 'Cancelled'])) {
            $newRoom->update(['status' => 'Available']);
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $room = $reservation->room;

        if ($room) {
            $room->update(['status' => 'Available']);
        }

        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
    public function confirm(Reservation $reservation)
    {
        $reservation->update([
            'status' => 'Confirmed',
        ]);

        $reservation->room->update([
            'status' => 'Booked',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation confirmed successfully.');
    }

    public function checkIn(Reservation $reservation)
    {
        $reservation->update([
            'status' => 'Checked In',
        ]);

        $reservation->room->update([
            'status' => 'Booked',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Guest checked in successfully.');
    }

    public function checkOut(Reservation $reservation)
    {
        $reservation->update([
            'status' => 'Checked Out',
        ]);

        $reservation->room->update([
            'status' => 'Available',
        ]);
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Guest Checked Out',
            'description' => ($reservation->customer->full_name ?? 'Guest') . ' checked out from Room ' . ($reservation->room->room_number ?? 'N/A') . '.',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Guest checked out successfully. Room is now available.');
    }

    public function cancel(Reservation $reservation)
    {
        $reservation->update([
            'status' => 'Cancelled',
        ]);

        $reservation->room->update([
            'status' => 'Available',
        ]);
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Reservation Cancelled',
            'description' => 'Reservation for ' . ($reservation->customer->full_name ?? 'guest') . ' was cancelled.',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservation cancelled successfully.');
    }
    public function paymentCheckIn(Reservation $reservation)
    {
        $reservation->load(['customer', 'room']);

        $balanceDue = max($reservation->total_price - $reservation->amount_paid, 0);

        return view('reservations.payment-check-in', compact('reservation', 'balanceDue'));
    }

    public function processCheckIn(Request $request, Reservation $reservation)
    {
        $request->validate([
            'payment_method' => 'required',
            'payment_status' => 'required|in:Paid,Partially Paid',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        if ($request->amount_paid <= 0) {
            return back()
                ->withInput()
                ->withErrors(['amount_paid' => 'Customer must make a payment before check-in.']);
        }

        $reservation->update([
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_status,
            'amount_paid' => $request->amount_paid,
            'status' => 'Checked In',
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Payment Processed',
            'description' => 'Payment of $' . number_format($request->amount_paid, 2) . ' recorded for ' . ($reservation->customer->full_name ?? 'guest') . '.',
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Guest Checked In',
            'description' => ($reservation->customer->full_name ?? 'Guest') . ' checked into Room ' . ($reservation->room->room_number ?? 'N/A') . '.',
        ]);

        if ($reservation->room) {
            $reservation->room->update([
                'status' => 'Booked',
            ]);
        }

        return redirect()->route('operations.index', 'in-house')
            ->with('success', 'Payment recorded and guest checked in successfully.');
    }
}