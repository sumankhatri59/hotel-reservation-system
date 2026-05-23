<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reservation;
use App\Models\Room;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'Available')->count();
        $bookedRooms = Room::where('status', 'Booked')->count();
        $maintenanceRooms = Room::where('status', 'Maintenance')->count();

        $totalCustomers = Customer::count();

        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'Pending')->count();
        $confirmedReservations = Reservation::where('status', 'Confirmed')->count();
        $checkedInReservations = Reservation::where('status', 'Checked In')->count();
        $checkedOutReservations = Reservation::where('status', 'Checked Out')->count();
        $cancelledReservations = Reservation::where('status', 'Cancelled')->count();

        $bookingValue = Reservation::sum('total_price');
        $totalRevenue = Reservation::sum('amount_paid');
        $balanceDue = max($bookingValue - $totalRevenue, 0);

        $paidReservations = Reservation::where('payment_status', 'Paid')->count();
        $partialReservations = Reservation::where('payment_status', 'Partially Paid')->count();
        $unpaidReservations = Reservation::where('payment_status', 'Unpaid')->count();

        $recentReservations = Reservation::with(['customer', 'room'])
            ->latest()
            ->take(8)
            ->get();

        return view('reports.index', compact(
            'totalRooms',
            'availableRooms',
            'bookedRooms',
            'maintenanceRooms',
            'totalCustomers',
            'totalReservations',
            'pendingReservations',
            'confirmedReservations',
            'checkedInReservations',
            'checkedOutReservations',
            'cancelledReservations',
            'bookingValue',
            'totalRevenue',
            'balanceDue',
            'paidReservations',
            'partialReservations',
            'unpaidReservations',
            'recentReservations'
        ));
    }
    public function printCustomers()
{
    $title = 'Customer List Report';
    $customers = Customer::latest()->get();

    return view('reports.print-customers', compact('title', 'customers'));
}

public function exportCustomers(): StreamedResponse
{
    $customers = Customer::latest()->get();

    $fileName = 'customer-list-report.csv';

    return response()->streamDownload(function () use ($customers) {
        $handle = fopen('php://output', 'w');

        fputcsv($handle, ['Full Name', 'Email', 'Phone', 'Address', 'ID Type', 'State', 'Licence Number', 'Card Number', 'Passport Number']);

        foreach ($customers as $customer) {
            fputcsv($handle, [
                $customer->full_name,
                $customer->email,
                $customer->phone,
                $customer->address,
                $customer->id_type,
                $customer->license_state,
                $customer->license_number,
                $customer->card_number,
                $customer->passport_number,
            ]);
        }

        fclose($handle);
    }, $fileName);
}

public function printArrivals()
{
    $title = "Today's Arrivals Report";
    $today = now('Australia/Sydney')->toDateString();

    $reservations = Reservation::with(['customer', 'room'])
        ->where('check_in_date', $today)
        ->latest()
        ->get();

    return view('reports.print-reservations', compact('title', 'reservations'));
}

public function exportArrivals(): StreamedResponse
{
    $today = now('Australia/Sydney')->toDateString();

    $reservations = Reservation::with(['customer', 'room'])
        ->where('check_in_date', $today)
        ->latest()
        ->get();

    return $this->exportReservationCsv($reservations, 'todays-arrivals-report.csv');
}

public function printDepartures()
{
    $title = "Today's Departures Report";
    $today = now('Australia/Sydney')->toDateString();

    $reservations = Reservation::with(['customer', 'room'])
        ->where('check_out_date', $today)
        ->latest()
        ->get();

    return view('reports.print-reservations', compact('title', 'reservations'));
}

public function exportDepartures(): StreamedResponse
{
    $today = now('Australia/Sydney')->toDateString();

    $reservations = Reservation::with(['customer', 'room'])
        ->where('check_out_date', $today)
        ->latest()
        ->get();

    return $this->exportReservationCsv($reservations, 'todays-departures-report.csv');
}

public function printInHouse()
{
    $title = 'In-house Guests Report';

    $reservations = Reservation::with(['customer', 'room'])
        ->where('status', 'Checked In')
        ->latest()
        ->get();

    return view('reports.print-reservations', compact('title', 'reservations'));
}

public function exportInHouse(): StreamedResponse
{
    $reservations = Reservation::with(['customer', 'room'])
        ->where('status', 'Checked In')
        ->latest()
        ->get();

    return $this->exportReservationCsv($reservations, 'in-house-guests-report.csv');
}

public function printReservations()
{
    $title = 'All Reservations Report';

    $reservations = Reservation::with(['customer', 'room'])
        ->latest()
        ->get();

    return view('reports.print-reservations', compact('title', 'reservations'));
}

public function exportReservations(): StreamedResponse
{
    $reservations = Reservation::with(['customer', 'room'])
        ->latest()
        ->get();

    return $this->exportReservationCsv($reservations, 'all-reservations-report.csv');
}

private function exportReservationCsv($reservations, string $fileName): StreamedResponse
{
    return response()->streamDownload(function () use ($reservations) {
        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'Guest Name',
            'Email',
            'Phone',
            'Room Number',
            'Room Type',
            'Check-in',
            'Check-out',
            'Nights',
            'Reservation Status',
            'Payment Status',
            'Payment Method',
            'Total Price',
            'Amount Paid',
            'Balance Due',
        ]);

        foreach ($reservations as $reservation) {
            fputcsv($handle, [
                $reservation->customer->full_name ?? 'N/A',
                $reservation->customer->email ?? 'N/A',
                $reservation->customer->phone ?? 'N/A',
                $reservation->room->room_number ?? 'N/A',
                $reservation->room->room_type ?? 'N/A',
                $reservation->check_in_date,
                $reservation->check_out_date,
                $reservation->total_nights,
                $reservation->status,
                $reservation->payment_status,
                $reservation->payment_method,
                $reservation->total_price,
                $reservation->amount_paid,
                max($reservation->total_price - $reservation->amount_paid, 0),
            ]);
        }

        fclose($handle);
    }, $fileName);
}
public function printCustomDateRange(Request $request)
{
    $request->validate([
        'from_date' => 'required|date',
        'to_date' => 'required|date|after_or_equal:from_date',
        'report_type' => 'required|in:check_in,check_out,created',
    ]);

    $title = $this->getCustomReportTitle($request->report_type, $request->from_date, $request->to_date);

    $reservations = $this->getCustomReportReservations(
        $request->report_type,
        $request->from_date,
        $request->to_date
    );

    return view('reports.print-reservations', compact('title', 'reservations'));
}

public function exportCustomDateRange(Request $request): StreamedResponse
{
    $request->validate([
        'from_date' => 'required|date',
        'to_date' => 'required|date|after_or_equal:from_date',
        'report_type' => 'required|in:check_in,check_out,created',
    ]);

    $fileName = 'custom-date-range-report-' . now('Australia/Sydney')->format('Y-m-d-His') . '.csv';

    $reservations = $this->getCustomReportReservations(
        $request->report_type,
        $request->from_date,
        $request->to_date
    );

    return $this->exportReservationCsv($reservations, $fileName);
}

private function getCustomReportReservations(string $reportType, string $fromDate, string $toDate)
{
    $query = Reservation::with(['customer', 'room']);

    if ($reportType === 'check_in') {
        $query->whereBetween('check_in_date', [$fromDate, $toDate]);
    }

    if ($reportType === 'check_out') {
        $query->whereBetween('check_out_date', [$fromDate, $toDate]);
    }

    if ($reportType === 'created') {
        $query->whereDate('created_at', '>=', $fromDate)
              ->whereDate('created_at', '<=', $toDate);
    }

    return $query->latest()->get();
}

private function getCustomReportTitle(string $reportType, string $fromDate, string $toDate): string
{
    $from = \Carbon\Carbon::parse($fromDate)->format('d M Y');
    $to = \Carbon\Carbon::parse($toDate)->format('d M Y');

    if ($reportType === 'check_in') {
        return "Custom Arrivals Report ({$from} to {$to})";
    }

    if ($reportType === 'check_out') {
        return "Custom Departures Report ({$from} to {$to})";
    }

    return "Custom Reservations Created Report ({$from} to {$to})";
}
}