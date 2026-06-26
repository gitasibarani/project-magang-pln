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
        @php
            $categories = $categories ?? collect();
            $locations = $locations ?? collect();
        @endphp

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#filterContent"
                aria-expanded="false" aria-controls="filterContent">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <a href="{{ route('admin.report.print', request()->query()) }}" target="_blank"
                class="btn btn-outline-primary btn-sm">
                <i class="fas fa-print me-1"></i> Print
            </a>
        </div>

        <div class="collapse {{ request()->hasAny(['category_id', 'location_id', 'status', 'date_filter', 'start_date', 'end_date']) ? 'show' : '' }}"
            id="filterContent">
            <div class="card mb-4 filter-card shadow-sm">
                <div class="card-body py-3">
                    <form method="GET" action="{{ route('admin.report.index') }}" id="filterForm">
                        <div class="row gx-3 gy-3 align-items-end">
                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label class="form-label mb-1" for="category_id">Kategori</label>
                                <select name="category_id" id="category_id" class="form-select form-select-sm">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label class="form-label mb-1" for="location_id">Lokasi</label>
                                <select name="location_id" id="location_id" class="form-select form-select-sm">
                                    <option value="">Semua Lokasi</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}"
                                            {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->locationName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label class="form-label mb-1" for="status">Status</label>
                                <select name="status" id="status" class="form-select form-select-sm">
                                    <option value="">Semua Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>
                                        Expired
                                    </option>
                                </select>
                            </div>

                            <div class="col-lg-2 col-md-4 col-sm-6">
                                <label class="form-label mb-1" for="date_filter">Periode</label>
                                <select name="date_filter" id="date_filter" class="form-select form-select-sm">
                                    <option value="">Semua Waktu</option>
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

                            <div class="col-lg-2 col-md-4 col-sm-4">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-search me-1"></i> Terapkan
                                    </button>
                                </div>

                            </div>

                            <div class="col-lg-2 col-md-4 col-sm-4">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.report.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-redo me-1"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label mb-1" for="start_date">Dari Tanggal</label>
                                <input type="date" name="start_date" id="start_date" class="form-control form-control-sm"
                                    value="{{ request('start_date') }}">
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label mb-1" for="end_date">Sampai Tanggal</label>
                                <input type="date" name="end_date" id="end_date" class="form-control form-control-sm"
                                    value="{{ request('end_date') }}">
                            </div>
                        </div>
                    </form>
                </div>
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
                        Lokasi: {{ $locations->firstWhere('id', request('location_id'))->locationName ?? '-' }}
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

        {{-- Tabel Data --}}
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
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
                            @forelse($products as $index => $product)
                                <tr>
                                    <td>{{ $products->firstItem() + $index }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ TanggalID($product->date_product_add ?? $product->created_at) }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $product->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $product->location->locationName ?? '-' }}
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
                    {{ $products->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .card {
                box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
                border: none;
                border-radius: 12px;
            }

            .card-header {
                background-color: #f8f9fa;
                border-bottom: 1px solid #dee2e6;
            }

            .filter-card {
                background: #ffffff;
                border: 1px solid #e8ebef;
            }

            .filter-card .form-label {
                font-size: 0.85rem;
                font-weight: 600;
                color: #4f5d75;
            }

            .filter-card .form-control {
                min-height: calc(1.5em + 0.75rem + 2px);
                border-radius: 0.5rem;
            }

            .filter-card .btn {
                min-height: 40px;
            }

            .table thead th {
                border-bottom-width: 2px;
            }

            .alert-info {
                background-color: #eef6ff;
                border-color: #d5e6ff;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Auto submit saat filter berubah
            document.addEventListener('DOMContentLoaded', function() {
                const filterForm = document.getElementById('filterForm');
                const filterFields = filterForm ? filterForm.querySelectorAll('select, input[type="date"]') : [];
                const filterToggle = document.querySelector(
                    '[data-bs-toggle="collapse"][data-bs-target="#filterContent"]');
                const filterContent = document.getElementById('filterContent');

                filterFields.forEach(field => {
                    field.addEventListener('change', function() {
                        if (filterForm) {
                            filterForm.submit();
                        }
                    });
                });

                if (filterToggle && filterContent && typeof bootstrap === 'undefined') {
                    filterToggle.addEventListener('click', function() {
                        filterContent.classList.toggle('show');
                        filterContent.style.display = filterContent.classList.contains('show') ? 'block' :
                            'none';
                    });
                }
            });
        </script>
    @endpush
@endsection
