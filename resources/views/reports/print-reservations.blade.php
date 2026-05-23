<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111827;
            margin: 30px;
        }

        .header {
            background: #111827;
            color: white;
            padding: 18px;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            font-size: 24px;
        }

        .meta {
            font-size: 13px;
            margin-top: 6px;
            color: #d1d5db;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th {
            background: #111827;
            color: white;
            padding: 7px;
            text-align: left;
        }

        td {
            border: 1px solid #d1d5db;
            padding: 7px;
        }

        .summary {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }

        .summary-card {
            border: 1px solid #d1d5db;
            padding: 10px;
            flex: 1;
        }

        .label {
            color: #6b7280;
            font-size: 12px;
        }

        .value {
            font-weight: bold;
            font-size: 18px;
            margin-top: 4px;
        }

        .no-print {
            margin-bottom: 20px;
        }

        .btn {
            background: #111827;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 8mm;
            }

            @page {
                size: A4 landscape;
                margin: 8mm;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn">Print / Save as PDF</button>
        <a href="{{ route('reports.index') }}" class="btn">Back</a>
    </div>

    <div class="header">
        <h1>{{ $title }}</h1>
        <div class="meta">
            Generated on {{ now('Australia/Sydney')->format('d M Y, h:i A') }} | Hotel Reservation System
        </div>
    </div>

    <div class="summary">
        <div class="summary-card">
            <div class="label">Total Records</div>
            <div class="value">{{ $reservations->count() }}</div>
        </div>

        <div class="summary-card">
            <div class="label">Total Booking Value</div>
            <div class="value">${{ number_format($reservations->sum('total_price'), 2) }}</div>
        </div>

        <div class="summary-card">
            <div class="label">Amount Paid</div>
            <div class="value">${{ number_format($reservations->sum('amount_paid'), 2) }}</div>
        </div>

        <div class="summary-card">
            <div class="label">Balance Due</div>
            <div class="value">${{ number_format(max($reservations->sum('total_price') - $reservations->sum('amount_paid'), 0), 2) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Guest</th>
                <th>Phone</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Nights</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->customer->full_name ?? 'N/A' }}</td>
                    <td>{{ $reservation->customer->phone ?? 'N/A' }}</td>
                    <td>
                        Room {{ $reservation->room->room_number ?? 'N/A' }}
                        <br>
                        {{ $reservation->room->room_type ?? 'N/A' }}
                    </td>
                    <td>{{ $reservation->check_in_date }}</td>
                    <td>{{ $reservation->check_out_date }}</td>
                    <td>{{ $reservation->total_nights }}</td>
                    <td>{{ $reservation->status }}</td>
                    <td>{{ $reservation->payment_status }}</td>
                    <td>${{ number_format($reservation->total_price, 2) }}</td>
                    <td>${{ number_format($reservation->amount_paid, 2) }}</td>
                    <td>${{ number_format(max($reservation->total_price - $reservation->amount_paid, 0), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>