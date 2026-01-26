@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Detail Barang - {{ $product->name }}</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Kode</th>
                    <td>{{ $product->product_code }}</td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $product->name }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $product->category->name }}</td>
                </tr>
                <tr>
                    <th>Tanggal Masuk</th>
                    <td>{{ TanggalID($product->date_product_add) }}</td>
                </tr>
                <tr>
                    <th>Tanggal Expired</th>
                    <td>{{ TanggalID($product->expiration_date) }}</td>
                </tr>
                <tr>
                    <th>Ditambahkan Oleh</th>
                    <td>{{ $product->user->name }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($product->status == 'active')
                            <span class="badge badge-success">{{ $product->status }}</span>
                        @else
                            <span class="badge badge-danger">{{ $product->status }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Nama Barang</th>
                    <td>{{ $product->price }}</td>
                </tr>
                <tr>
                    <th>Gambar</th>
                    <td>
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" width="150px">
                    </td>
                </tr>
            </table>

            {{-- <h5>Riwayat Perbaikan</h5>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Diperbaiki Oleh</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($product->repairs as $repair)
                        <tr>
                            <td>{{ $repair->repaired_date }}</td>
                            <td>{{ $repair->repaired_by }}</td>
                            <td>{{ $repair->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada riwayat perbaikan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table> --}}

            <a href="{{ route('admin.product.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
