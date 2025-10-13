@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body ">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-primary bubble-shadow-small">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Users</p>
                                <h4 class="card-title">{{ App\Models\User::count() ?? '0' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-info bubble-shadow-small">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Aset Aktif</p>
                                <h4 class="card-title">
                                    {{ \App\Models\Product::where('status', 'active')->count() ?? '0' }}
                                </h4>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-success bubble-shadow-small">
                                <i class="fas fa-wrench"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Repairs</p>
                                <h4 class="card-title">{{ App\Models\Repair::count() ?? '0' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card card-stats card-round">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-icon">
                            <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                <i class="fas fa-recycle"></i>
                            </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                            <div class="numbers">
                                <p class="card-category">Total Aset</p>
                                <h4 class="card-title">{{ App\Models\Product::count() ?? '0' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($expiringProducts->count())
        <div class="card shadow-sm border-left-warning mb-4">
            <div class="card-body">
                <h5 class="mb-3" style="color: #0c0c0c; font-weight: ;">
                    ⚠️ Daftar Barang yang Akan Expired (Kurang dari 30 hari)
                </h5>

                <div class="d-flex flex-wrap gap-3">
                    @php
                        $colors = ['#f8d7da', '#d1ecf1', '#d4edda', '#fff3cd', '#e2e3e5'];
                    @endphp

                    @foreach ($expiringProducts as $product)
                        @php
                            $color = $colors[$loop->index % count($colors)];
                        @endphp
                        <div class="p-3 rounded shadow-sm"
                            style="background-color: {{ $color }}; min-width: 1000px;">
                            <strong>{{ $product->name }}</strong><br>
                            <small class="text-muted">
                                📅 Expired: {{ \Carbon\Carbon::parse($product->expiration_date)->format('d M Y') }}
                            </small>
                            <div class="mt-2">
                                <span class="badge bg-warning text-dark">Segera Expired</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection
