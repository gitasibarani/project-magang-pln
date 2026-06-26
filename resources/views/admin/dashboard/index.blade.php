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
                                <p class="card-category">Asset Active</p>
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
                                <p class="card-category">Total Inventory</p>
                                <h4 class="card-title">{{ App\Models\Product::count() ?? '0' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm border-left-warning mb-4">
        <div class="card-body">
            <h5 class="mb-3" style="color: #0c0c0c; font-weight: ;">
                Ringkasan Aset
            </h5>

            @if (isset($labels) && count($labels))
                <div class="row">
                    <div class="col-md-6">
                        <canvas id="expiryCategoryChart" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                        <div class="list-group">
                            @foreach ($labels as $i => $label)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $label }}</strong>
                                    </div>
                                    <span class="badge bg-primary ms-2">{{ $counts[$i] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('expiryCategoryChart').getContext('2d');
                        const labels = @json($labels);
                        const data = @json($counts);
                        const total = data.reduce((sum, v) => sum + v, 0) || 1;

                        const bgColors = [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#20c997'
                        ];

                        new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: data,
                                    backgroundColor: bgColors.slice(0, labels.length),
                                    hoverOffset: 8
                                }]
                            },
                            options: {
                                plugins: {
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const value = context.parsed;
                                                const percent = ((value / total) * 100).toFixed(1);
                                                return `${context.label}: ${value} (${percent}%)`;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    });
                </script>
            @else
                <div class="text-center text-muted">Tidak ada barang yang akan expired dalam 30 hari.</div>
            @endif

        </div>
    </div>

    @if ($expiringProducts->count())
        <div class="card mt-4 shadow-sm border-left-warning">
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
