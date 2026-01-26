@extends('layouts.public')

@section('content')
    <style>
        .product-header {
            background: linear-gradient(135deg, #0066cc 0%, #004999 100%);
            color: white;
            padding: 1rem;
            border-radius: 10px 10px 0 0;
            position: relative;
            overflow: hidden;
        }

        .product-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: #ffc107;
            opacity: 0.1;
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 102, 204, 0.15);
            margin-bottom: 1rem;
            background: white;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
        }

        .info-item {
            background: white;
            padding: 1.25rem;
            border-radius: 8px;
            border-left: 4px solid #0066cc;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateX(5px);
            box-shadow: 0 3px 10px rgba(0, 102, 204, 0.1);
        }

        .info-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: #2d3748;
            font-weight: 500;
        }

        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            font-size: 0.9rem;
        }

        .status-active {
            background: #28a745;
            color: white;
        }

        .status-inactive {
            background: #6c757d;
            color: white;
        }

        .status-expired {
            background: #dc3545;
            color: white;
        }

        .repair-section {
            padding: 2rem;
            background: white;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #004999;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 3px solid #ffc107;
            display: inline-block;
        }

        .repair-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
            border-radius: 8px;
            overflow: hidden;
        }

        .repair-table thead {
            background: #0066cc;
            color: white;
        }

        .repair-table th {
            padding: 1rem;
            font-weight: 600;
            text-align: left;
        }

        .repair-table tbody tr {
            transition: background 0.2s ease;
            border-bottom: 1px solid #e9ecef;
        }

        .repair-table tbody tr:hover {
            background: #f8f9fa;
        }

        .repair-table td {
            padding: 1rem;
        }

        .doc-link {
            display: inline-block;
            padding: 0.4rem 1rem;
            background: #ffc107;
            color: #004999;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .doc-link:hover {
            background: #ffcd38;
            color: #004999;
            text-decoration: none;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .product-name {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            position: relative;
        }

        .product-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }
    </style>

    <div class="product-card">
        <div class="product-header">
            <h2 class="product-name">{{ $product->name }}</h2>
            <p class="product-subtitle">Informasi Detail & Monitoring Barang</p>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Kode Barang</div>
                <div class="info-value">{{ $product->product_code }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Kategori</div>
                <div class="info-value">{{ $product->category->name ?? '-' }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Status</div>
                <div class="info-value">
                    @php
                        $isExpired = strtotime($product->expiration_date) < time();
                    @endphp

                    @if ($product->status == 'active')
                        <span class="status-badge status-active">Active</span>
                    @elseif ($isExpired)
                        <span class="status-badge status-expired">Expired</span>
                    @else
                        <span class="status-badge status-inactive">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">Harga Barang</div>
                <div class="info-value">{{ $product->price }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Ditambahkan Oleh</div>
                <div class="info-value">{{ $product->user->name ?? '-' }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Gambar</div>
                <div class="info-value">
                    @if ($product->image && file_exists(public_path('uploads/' . $product->image)))
                        <img src="{{ asset('storage/products/' . $product->image) }}" width="100">
                    @else
                        <em>Tidak ada gambar</em>
                    @endif
                </div>
            </div>


            <div class="info-item">
                <div class="info-label">Tanggal Masuk</div>
                <div class="info-value">{{ TanggalID($product->date_product_add) }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Tanggal Expired</div>
                <div class="info-value">{{ TanggalID($product->expiration_date) }}</div>
            </div>
        </div>


        <div class="repair-section">
            <h2 class="section-title">Riwayat Monitoring & Perbaikan</h2>

            @if ($product->repairs->isEmpty())
                <div class="empty-state">
                    <p><em>Belum ada riwayat perbaikan.</em></p>
                </div>
            @else
                <table class="repair-table">
                    <thead>
                        <tr>
                            <th>Tanggal Perbaikan</th>
                            <th>Diperbaiki Oleh</th>
                            <th>Keterangan</th>
                            <th>Dokumen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product->repairs as $repair)
                            <tr>
                                <td>{{ TanggalID($repair->repaired_date) }}</td>
                                <td>{{ $repair->repaired_by }}</td>
                                <td>{{ $repair->description }}</td>
                                <td>
                                    @if ($repair->document)
                                        <a href="{{ asset('storage/repairs/' . $repair->document) }}" target="_blank"
                                            class="doc-link">
                                            Lihat PDF
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
