@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Ajukan Perpanjangan Aset</h4>

        <a href="{{ route('admin.perpanjangan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.perpanjangan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="product_id" class="form-label">Produk</label>
                <select name="product_id" id="product_id" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="old_expiration_date" class="form-label">Tanggal Expire Lama</label>
                <input type="date" name="old_expiration_date" id="old_expiration_date" class="form-control"
                    value="{{ old('old_expiration_date') }}" required>
            </div>

            <div class="mb-3">
                <label for="new_expiration_date" class="form-label">Tanggal Expire Baru</label>
                <input type="date" name="new_expiration_date" id="new_expiration_date" class="form-control"
                    value="{{ old('new_expiration_date') }}" required>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="3" required>{{ old('keterangan') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="dokumen_pendukung" class="form-label">Dokumen Pendukung (Opsional)</label>
                <input type="file" name="dokumen_pendukung" id="dokumen_pendukung" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Ajukan</button>
        </form>
    </div>
@endsection
