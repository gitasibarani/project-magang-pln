@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Daftar Notifikasi</h3>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($notifications as $notif)
                    <tr>
                        <td>{{ $notif->title }}</td>
                        <td>{{ $notif->message }}</td>
                        <td>{{ $notif->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if ($notif->is_read)
                                <span class="badge badge-success">Sudah Dibaca</span>
                            @else
                                <span class="badge badge-warning">Belum Dibaca</span>
                            @endif
                        </td>
                        <td>
                            @if (!$notif->is_read)
                                <form action="{{ route('admin.notifications.read', $notif->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-primary">Tandai Dibaca</button>
                                </form>
                            @else
                                <em>-</em>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
