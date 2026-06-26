<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Aset</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
            color: #1a1a1a;
            background: #fff;
            padding: 30px;
            line-height: 1.5;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #f5f5f5;
            padding: 40px;
            border-radius: 2px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .header {
            margin-bottom: 35px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        .header h1 {
            font-size: 24px;
            color: #1a1a1a;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .header .subtitle {
            color: #757575;
            font-size: 13px;
        }

        .btn-print {

            color: #fff;
            border: none;
            padding: 10px 24px;
            border-radius: 3px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-print:hover {
            background: #1976D2;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 30px 0;
        }

        .summary-card {
            background: #fafafa;
            padding: 24px;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
        }

        .summary-card h5 {
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 10px;
            color: #757575;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-card h3 {
            font-size: 32px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .filter-section {
            background: #f9f9f9;
            padding: 18px 20px;
            border-radius: 3px;
            margin: 25px 0;
            border-left: 3px solid #2196F3;
        }

        .filter-section strong {
            display: block;
            margin-bottom: 10px;
            color: #1a1a1a;
            font-size: 13px;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 500;
            margin: 3px 6px 3px 0;
            background: #e3f2fd;
            color: #1976D2;
            border: 1px solid #bbdefb;
        }

        .badge-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .badge-danger {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .table-wrapper {
            margin-top: 30px;
            overflow-x: auto;
            border: 1px solid #e0e0e0;
            border-radius: 3px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        thead {
            background: #fafafa;
            border-bottom: 2px solid #e0e0e0;
        }

        th {
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            color: #424242;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #f0f0f0;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #fafafa;
        }

        td {
            padding: 14px 16px;
            font-size: 13px;
            color: #424242;
        }

        td:first-child {
            font-weight: 500;
            color: #757575;
            width: 60px;
        }

        .no-data {
            text-align: center;
            padding: 50px 20px;
            color: #9e9e9e;
            font-size: 14px;
        }

        @media print {
            body {
                background: #ffffffb9;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 20px;
            }

            .no-print {
                display: none !important;
            }

            tbody tr:hover {
                background-color: transparent;
            }
        }

        @media (max-width: 768px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            table {
                font-size: 12px;
            }

            th,
            td {
                padding: 10px 12px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        @php
            $categories = $categories ?? collect();
            $locations = $locations ?? collect();
        @endphp

        <div class="no-print" style="text-align: right; margin-bottom: 20px;">
            <button class="btn-print" onclick="window.print()">🖨️</button>
        </div>

        <div class="header">
            <h1>Laporan Aset</h1>
            <p class="subtitle">Dicetak pada: {{ now()->format('d M Y, H:i') }}</p>
        </div>

        {{-- Ringkasan --}}
        {{-- <div class="summary">
            <div class="summary-card">
                <h5>Total Aset</h5>
                <h3>{{ $total }}</h3>
            </div>
            <div class="summary-card">
                <h5>Aset Aktif</h5>
                <h3>{{ $active }}</h3>
            </div>
            <div class="summary-card">
                <h5>Aset Expired</h5>
                <h3>{{ $expired }}</h3>
            </div>
        </div> --}}

        {{-- Info Filter Aktif --}}
        @if (request()->hasAny(['category_id', 'location_id', 'status', 'date_filter', 'start_date', 'end_date']))
            <div class="filter-section">
                <strong>Filter Aktif</strong>
                <div>
                    @if (request('category_id'))
                        <span class="badge">
                            Kategori: {{ $categories->firstWhere('id', request('category_id'))->name ?? '-' }}
                        </span>
                    @endif
                    @if (request('location_id'))
                        <span class="badge">
                            Lokasi: {{ $locations->firstWhere('id', request('location_id'))->locationName ?? '-' }}
                        </span>
                    @endif
                    @if (request('status'))
                        <span class="badge">
                            Status: {{ ucfirst(request('status')) }}
                        </span>
                    @endif
                    @if (request('date_filter'))
                        <span class="badge">
                            Periode:
                            @switch(request('date_filter'))
                                @case('today')
                                    Hari Ini
                                @break

                                @case('yesterday')
                                    Kemarin
                                @break

                                @case('this_week')
                                    Minggu Ini
                                @break

                                @case('this_month')
                                    Bulan Ini
                                @break

                                @case('this_year')
                                    Tahun Ini
                                @break
                            @endswitch
                        </span>
                    @endif
                    @if (request('start_date') && request('end_date'))
                        <span class="badge">
                            Tanggal: {{ date('d/m/Y', strtotime(request('start_date'))) }} -
                            {{ date('d/m/Y', strtotime(request('end_date'))) }}
                        </span>
                    @endif
                </div>
            </div>
        @endif

        {{-- Tabel Data --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Aset</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $index => $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $report->name }}</td>
                            <td>{{ TanggalID($report->date_product_add ?? $report->created_at) }}</td>
                            <td>{{ $report->category->name ?? '-' }}</td>
                            <td>{{ $report->location->locationName ?? '-' }}</td>
                            <td>
                                @if ($report->status == 'active')
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-danger">Expired</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="no-data">
                                Tidak ada data yang sesuai dengan filter
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
