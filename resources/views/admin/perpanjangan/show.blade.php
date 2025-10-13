@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Detail Perpanjangan</h4>

        <table class="table">
            <tr>
                <th>Kode</th>
                <td>{{ $perpanjangan->kode_perpanjangan }}</td>
            </tr>
            <tr>
                <th>Produk</th>
                <td>{{ $perpanjangan->product->name }}</td>
            </tr>
            <tr>
                <th>Pengaju</th>
                <td>{{ $perpanjangan->user->name }}</td>
            </tr>
            <tr>
                <th>Tanggal Pengajuan</th>
                <td>{{ $perpanjangan->tanggal_pengajuan }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($perpanjangan->status) }}</td>
            </tr>
            <tr>
                <th>Keterangan</th>
                <td>{{ $perpanjangan->keterangan }}</td>
            </tr>
            <tr>
                <th>Catatan</th>
                <td>{{ $perpanjangan->catatan ?? '-' }}</td>
            </tr>
        </table>

        <a href="{{ route('admin.perpanjangan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection
