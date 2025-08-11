@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.repair.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
                        @can('repairs.create')
                            <div class="input-group-prepend">
                                <a href="{{ route('admin.repair.create') }}" class="btn btn-primary" style="padding-top: 10px;"><i
                                        class="fa fa-plus-circle"></i> TAMBAH</a>
                            </div>
                        @endcan
                        <input type="text" class="form-control" name="q"
                            placeholder="cari berdasarkan nama repair">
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
                            <th scope="col">KODE BARANG</th>
                            <th scope="col">NAMA BARANG</th>
                            <th scope="col">TGL PERBAHARUAN</th>
                            <th scope="col">DIPERBAHARUI OLEH</th>
                            <th scope="col">KETERANGAN</th>
                            <th scope="col">DOKUMEN SERAH TERIMA</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($repairs as $no => $repair)
                            <tr>
                                <td style="text-align: center;width: 10%">
                                    {{ ++$no + ($repairs->currentPage() - 1) * $repairs->perPage() }}</td>
                                    <td>{{ $repair->product->product_code }}</td>
                                    <td>{{ $repair->product->name }}</td>
                                    <td>{{ TanggalID($repair->repaired_date) }}</td>
                                    <td>{{ $repair->repaired_by}}</td>
                                    <td>{{ $repair->description}}</td>
                                <td style="text-align:center">
                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#pdfModal">
                                        Lihat Dokumen
                                    </button>
                                    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-xl"> <!-- ukuran besar -->
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="pdfModalLabel">Pratinjau Dokumen Serah
                                                        Terima
                                                        Barang </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <iframe
                                                        src="{{ asset('/storage/repairs/' . $repair->document) }}"
                                                        width="100%" height="600px" style="border: none;"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @can('repairs.edit')
                                        <a href="{{ route('admin.repair.edit', $repair->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fa fa-pencil-alt"></i>
                                        </a>
                                    @endcan

                                    @can('products.delete')
                                    <button onClick="Delete(this.id)" class="btn btn-sm btn-danger" id="{{ $repair->id }}">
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
                {{ $repairs->links('vendor.pagination.bootstrap-5') }}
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
