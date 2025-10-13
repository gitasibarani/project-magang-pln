@extends('layouts.app')

@section('content')
    <div class="container">
        <h4>Daftar Perpanjangan Aset</h4>

        <a href="{{ route('admin.perpanjangan.create') }}" class="btn btn-primary mb-3">+ Ajukan Perpanjangan</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Pengaju</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($perpanjangans as $no => $p)
                    <tr>
                        <td style="text-align: center">
                            {{ ++$no + ($perpanjangans->currentPage() - 1) * $perpanjangans->perPage() }}
                        </td>
                        <td>{{ $p->kode_perpanjangan }}</td>
                        <td>{{ $p->product->name }}</td>
                        <td> {{ $p->product->category->name }} </td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->tanggal_pengajuan->format('d-m-Y H:i') }}</td>
                        <td>
                            {{-- @can('perpanjangan.edit')
                                <a href="{{ route('admin.perpanjangan.edit', $p->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fa fa-pencil-alt"></i>
                                </a>
                            @endcan --}}

                            @can('perpanjangan.delete')
                                <button onClick="Delete(this.id)" class="btn btn-sm btn-danger" id="{{ $p->id }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            @endcan


                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $perpanjangans->links() }}
    </div>

    <script>
        //ajax delete
        function Delete(id) {
            var id = id;
            var token = $("meta[name='csrf-token']").attr("content");

            swal({
                title: "APAKAH KAMU YAKIN ?",
                text: "INGIN MENGHAPUS DATA INI!",
                icon: "warning",
                buttons: [
                    'TIDAK',
                    'YA'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if (isConfirm) {

                    //ajax delete
                    jQuery.ajax({
                        url: "/admin/perpanjangan/" + id,
                        data: {
                            "id": id,
                            "_token": token
                        },
                        type: 'DELETE',
                        success: function(response) {
                            if (response.status == "success") {
                                swal({
                                    title: 'BERHASIL!',
                                    text: 'DATA BERHASIL DIHAPUS!',
                                    icon: 'success',
                                    timer: 1000,
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                    buttons: false,
                                }).then(function() {
                                    location.reload();
                                });
                            } else {
                                swal({
                                    title: 'GAGAL!',
                                    text: 'DATA GAGAL DIHAPUS!',
                                    icon: 'error',
                                    timer: 1000,
                                    showConfirmButton: false,
                                    showCancelButton: false,
                                    buttons: false,
                                }).then(function() {
                                    location.reload();
                                });
                            }
                        }
                    });

                } else {
                    return true;
                }
            })
        }
    </script>
@endsection
