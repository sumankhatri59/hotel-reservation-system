<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReservationController;
use App\Models\Room;
use App\Models\Customer;
use App\Models\Reservation;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
        $today = now()->toDateString();

    $todaysCheckIns = Reservation::with(['customer', 'room'])
        ->where('check_in_date', $today)
        ->get();

    $todaysCheckOuts = Reservation::with(['customer', 'room'])
        ->where('check_out_date', $today)
        ->get();

    $currentGuests = Reservation::with(['customer', 'room'])
        ->where('status', 'Checked In')
        ->get();
    $totalRooms = Room::count();
    $availableRooms = Room::where('status', 'Available')->count();
    $bookedRooms = Room::where('status', 'Booked')->count();
    $maintenanceRooms = Room::where('status', 'Maintenance')->count();

    $totalCustomers = Customer::count();

    $activeReservations = Reservation::whereIn('status', ['Pending', 'Confirmed', 'Checked In'])->count();
    $totalReservations = Reservation::count();
    $checkedInReservations = Reservation::where('status', 'Checked In')->count();
    $confirmedReservations = Reservation::where('status', 'Confirmed')->count();

    $totalRevenue = Reservation::sum('amount_paid');

    $recentReservations = Reservation::with(['customer', 'room'])
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalRooms',
        'availableRooms',
        'bookedRooms',
        'maintenanceRooms',
        'totalCustomers',
        'activeReservations',
        'totalReservations',
        'checkedInReservations',
        'confirmedReservations',
        'totalRevenue',
        'recentReservations',
        'todaysCheckIns',
        'todaysCheckOuts',
        'currentGuests'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('rooms', RoomController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('reservations', ReservationController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/reservations/{reservation}/confirm', [ReservationController::class, 'confirm'])->name('reservations.confirm');
    Route::patch('/reservations/{reservation}/check-in', [ReservationController::class, 'checkIn'])->name('reservations.checkIn');
    Route::patch('/reservations/{reservation}/check-out', [ReservationController::class, 'checkOut'])->name('reservations.checkOut');
    Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::get('/operations/{type}', [OperationController::class, 'index'])->name('operations.index');
    Route::get('/reservations/{reservation}/payment-check-in', [ReservationController::class, 'paymentCheckIn'])
    ->name('reservations.paymentCheckIn');
    Route::patch('/reservations/{reservation}/process-check-in', [ReservationController::class, 'processCheckIn'])
    ->name('reservations.processCheckIn');
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/reports/customers/print', [ReportController::class, 'printCustomers'])->name('reports.customers.print');
    Route::get('/reports/customers/export', [ReportController::class, 'exportCustomers'])->name('reports.customers.export');

    Route::get('/reports/arrivals/print', [ReportController::class, 'printArrivals'])->name('reports.arrivals.print');
    Route::get('/reports/arrivals/export', [ReportController::class, 'exportArrivals'])->name('reports.arrivals.export');

    Route::get('/reports/departures/print', [ReportController::class, 'printDepartures'])->name('reports.departures.print');
    Route::get('/reports/departures/export', [ReportController::class, 'exportDepartures'])->name('reports.departures.export');

    Route::get('/reports/in-house/print', [ReportController::class, 'printInHouse'])->name('reports.inHouse.print');
    Route::get('/reports/in-house/export', [ReportController::class, 'exportInHouse'])->name('reports.inHouse.export');

    Route::get('/reports/reservations/print', [ReportController::class, 'printReservations'])->name('reports.reservations.print');
    Route::get('/reports/reservations/export', [ReportController::class, 'exportReservations'])->name('reports.reservations.export');

    Route::get('/reports/custom-date-range/print', [ReportController::class, 'printCustomDateRange'])
    ->name('reports.customDateRange.print');

    Route::get('/reports/custom-date-range/export', [ReportController::class, 'exportCustomDateRange'])
    ->name('reports.customDateRange.export');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
