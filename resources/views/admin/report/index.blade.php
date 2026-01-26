@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="mb-4">
            <h1>Laporan Aset</h1>
        </div>

        {{-- Ringkasan --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Total Aset</h5>
                        <h2 class="card-text">{{ $total }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-success">Aset Aktif</h5>
                        <h2 class="card-text">{{ $active }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-danger">Aset Expired</h5>
                        <h2 class="card-text">{{ $expired }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card mb-6 filter-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-filter"></i> Filter Data</h5>
            </div>
            <div class="card-body" id="filterBody">
                <form method="GET" action="{{ route('admin.report.index') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="category_id">Kategori:</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">-- Semua Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="location_id">Lokasi:</label>
                                <select name="location_id" id="location_id" class="form-control">
                                    <option value="">-- Semua Lokasi --</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}"
                                            {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="">-- Semua Status --</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>
                                        Expired
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="date_filter">Periode:</label>
                                <select name="date_filter" id="date_filter" class="form-control">
                                    <option value="">-- Semua Waktu --</option>
                                    <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>
                                        Hari Ini
                                    </option>
                                    <option value="yesterday"
                                        {{ request('date_filter') == 'yesterday' ? 'selected' : '' }}>
                                        Kemarin
                                    </option>
                                    <option value="this_week"
                                        {{ request('date_filter') == 'this_week' ? 'selected' : '' }}>
                                        Minggu Ini
                                    </option>
                                    <option value="this_month"
                                        {{ request('date_filter') == 'this_month' ? 'selected' : '' }}>
                                        Bulan Ini
                                    </option>
                                    <option value="this_year"
                                        {{ request('date_filter') == 'this_year' ? 'selected' : '' }}>
                                        Tahun Ini
                                    </option>
                                    <option value="custom"
                                        {{ request('start_date') || request('end_date') ? 'selected' : '' }}>
                                        Rentang Tanggal
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Custom Date Range --}}
                    <div class="row" id="customDateRange"
                        style="display: {{ request('start_date') || request('end_date') ? 'flex' : 'none' }};">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Dari Tanggal:</label>
                                <input type="date" name="start_date" id="start_date" class="form-control"
                                    value="{{ request('start_date') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end_date">Sampai Tanggal:</label>
                                <input type="date" name="end_date" id="end_date" class="form-control"
                                    value="{{ request('end_date') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Terapkan Filter
                            </button>
                            <a href="{{ route('admin.report.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Info Filter Aktif --}}
        @if (request()->hasAny(['category_id', 'location_id', 'status', 'date_filter', 'start_date', 'end_date']))
            <div class="alert alert-info mb-3">
                <strong>Filter Aktif:</strong>
                @if (request('category_id'))
                    <span class="badge badge-primary">
                        Kategori: {{ $categories->firstWhere('id', request('category_id'))->name ?? '-' }}
                    </span>
                @endif
                @if (request('location_id'))
                    <span class="badge badge-primary">
                        Lokasi: {{ $locations->firstWhere('id', request('location_id'))->locationname ?? '-' }}
                    </span>
                @endif
                @if (request('status'))
                    <span class="badge badge-primary">
                        Status: {{ ucfirst(request('status')) }}
                    </span>
                @endif
                @if (request('date_filter'))
                    <span class="badge badge-primary">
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
                    <span class="badge badge-primary">
                        Tanggal: {{ date('d/m/Y', strtotime(request('start_date'))) }} -
                        {{ date('d/m/Y', strtotime(request('end_date'))) }}
                    </span>
                @endif
            </div>
        @endif

        <div class="d-flex justify-content-end mb-3 gap-2">
            <button id="toggleFilters" class="btn btn-light">
                <i class="fas fa-chevron-down"></i> Toggle Filter
            </button>

            <a href="{{ route('admin.report.print', request()->query()) }}" target="_blank"
                class="btn btn-outline-primary">
                <i class="fas fa-print"></i> Print Laporan
            </a>
        </div>

        {{-- Tabel Data --}}
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $index => $product)
                                <tr>
                                    <td>{{ $products->firstItem() + $index }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $product->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ $product->location->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($product->status == 'active')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Expired</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <h5>Tidak Ditemukan</h5>
                                            <p>Tidak ada data yang sesuai dengan filter yang dipilih</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .card {
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                border: none;
                border-radius: 8px;
            }

            .card-header {
                background-color: #f8f9fa;
                border-bottom: 2px solid #dee2e6;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Toggle custom date range
            document.getElementById('date_filter').addEventListener('change', function() {
                const customDateRange = document.getElementById('customDateRange');
                if (this.value === 'custom') {
                    customDateRange.style.display = 'flex';
                } else {
                    customDateRange.style.display = 'none';
                    // Clear custom date inputs when not using custom
                    document.getElementById('start_date').value = '';
                    document.getElementById('end_date').value = '';
                }
            });

            // Auto submit saat filter berubah (opsional)
            document.addEventListener('DOMContentLoaded', function() {
                const autoSubmit = false; // Set true untuk auto submit

                if (autoSubmit) {
                    const selects = document.querySelectorAll('#filterForm select');
                    selects.forEach(select => {
                        select.addEventListener('change', function() {
                            if (this.id !== 'date_filter' || this.value !== 'custom') {
                                document.getElementById('filterForm').submit();
                            }
                        });
                    });
                }
            });
        </script>
    @endpush
@endsection
