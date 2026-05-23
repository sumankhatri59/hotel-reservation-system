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
            font-size: 12px;
        }

        th {
            background: #111827;
            color: white;
            padding: 8px;
            text-align: left;
        }

        td {
            border: 1px solid #d1d5db;
            padding: 8px;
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
                margin: 10mm;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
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

    <table>
        <thead>
            <tr>
                <th>Guest Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>ID Type</th>
                <th>ID Details</th>
            </tr>
        </thead>

        <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->full_name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone ?? 'N/A' }}</td>
                    <td>{{ $customer->address ?? 'N/A' }}</td>
                    <td>{{ $customer->id_type ?? 'N/A' }}</td>
                    <td>
                        @if($customer->id_type == 'Driver Licence')
                            {{ $customer->license_state }} | Licence: {{ $customer->license_number }} | Card: {{ $customer->card_number }}
                        @elseif($customer->id_type == 'Passport')
                            Passport: {{ $customer->passport_number }}
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No customers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>