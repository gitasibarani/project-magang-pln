@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.perpanjangan.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
                        @can('perpanjangan.create')
                            <div class="input-group-prepend">
                                <a href="{{ route('admin.perpanjangan.create') }}" class="btn btn-primary"
                                    style="padding-top: 10px;"><i class="fa fa-plus-circle"></i> TAMBAH</a>
                            </div>
                        @endcan
                        <input type="text" class="form-control" name="q"
                            placeholder="cari berdasarkan nama perpanjangan">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> CARI
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-head-bg-success table-striped">
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width: 10%">NO</th>
                            <th scope="col">KODE</th>
                            <th scope="col">NAMA BARANG</th>
                            <th scope="col">KATEGORI</th>
                            {{-- <th scope="col">DIAJUKAN OLEH</th> --}}
                            <th scope="col">TANGGAL PENGAJUAN</th>
                            <th scope="col">DOKUMEN PERPANJANGAN</th>
                            <th scope="col">AKSI</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perpanjangans as $no => $perpanjangan)
                            <tr>
                                <td style="text-align: center;width: 10%">
                                    {{ ++$no + ($perpanjangans->currentPage() - 1) * $perpanjangans->perPage() }}</td>
                                <td>{{ $perpanjangan->product->product_code }}</td>
                                <td>{{ $perpanjangan->product->name }}</td>
                                <td>{{ $perpanjangan->product->category->name }}</td>
                                {{-- <td>{{ $perpanjangan->repaired_by }}</td> --}}
                                <td>{{ $perpanjangan->tanggal_pengajuan->format('d-m-Y H:i') }}</td>
                                <td>{{ $perpanjangan->document }}
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#pdfModal">
                                        Lihat Dokumen
                                    </button>
                                    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-xl"> <!-- ukuran besar -->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="pdfModalLabel">Pratinjau Dokumen
                                                        Perpanjangan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <iframe
                                                        src="{{ asset('/storage/perpanjangan/' . $perpanjangan->document) }}"
                                                        width="100%" height="600px" style="border: none;"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @can('perpanjangan.edit')
                                        <a href="{{ route('admin.perpanjangan.edit', $perpanjangan->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fa fa-pencil-alt"></i>
                                        </a>
                                    @endcan

                                    @can('products.delete')
                                        <button onClick="Delete(this.id)" class="btn btn-sm btn-danger"
                                            id="{{ $perpanjangan->id }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="text-align: center">
                {{ $perpanjangans->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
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
                        url: "/admin/repair/" + id,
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
