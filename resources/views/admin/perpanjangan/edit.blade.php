@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Update Status Perpanjangan</h4>

        <form action="{{ route('admin.perpanjangan.update', $perpanjangan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="pending" {{ $perpanjangan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ $perpanjangan->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ $perpanjangan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Catatan</label>
                <textarea name="catatan" class="form-control">{{ $perpanjangan->catatan }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.perpanjangan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
