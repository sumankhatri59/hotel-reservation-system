<?php

namespace App\Http\Controllers;

use App\Models\Reservation;

class OperationController extends Controller
{
    public function index($type)
    {
        $today = now()->toDateString();

        if ($type === 'check-ins') {
            $title = "Today's Check-ins";
            $reservations = Reservation::with(['customer', 'room'])
                ->where('check_in_date', $today)
                ->latest()
                ->get();
        } elseif ($type === 'check-outs') {
            $title = "Today's Check-outs";
            $reservations = Reservation::with(['customer', 'room'])
                ->where('check_out_date', $today)
                ->latest()
                ->get();
        } elseif ($type === 'in-house') {
            $title = "In-house Guests";
            $reservations = Reservation::with(['customer', 'room'])
                ->where('status', 'Checked In')
                ->latest()
                ->get();
        } else {
            abort(404);
        }

        return view('operations.index', compact('title', 'reservations', 'type'));
    }
}