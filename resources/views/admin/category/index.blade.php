@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.category.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
                        @can('categories.create')
                            <div class="input-group-prepend">
                                <a href="{{ route('admin.category.create') }}" class="btn btn-primary"
                                    style="padding-top: 10px;"><i class="fa fa-plus-circle"></i> TAMBAH</a>
                            </div>
                        @endcan
                        <input type="text" class="form-control" name="q"
                            placeholder="cari berdasarkan nama category">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> CARI
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <table class="table table-head-bg-success table-responsive table-striped">
                <thead>
                    <tr>
                        <th scope="col" style="text-align: center;width: 10%">No</th>
                        <th scope="col" style="width: 50%">GAMBAR</th>
                        <th scope="col">NAMA KATEGORI</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $no => $category)
                        <tr>
                            <td style="text-align: center;width: 10%">
                                {{ ++$no + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                            <td><img src="{{ $category->image }}" alt="" width="10%" srcset=""></td>
                            <td>{{ $category->name }}</td>
                            <td>
                                @can('categories.edit')
                                    <a href="{{ route('admin.category.edit', $category->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>
                                @endcan

                                @can('categories.delete')
                                    <button onClick="Delete(this.id)" class="btn btn-sm btn-danger" id="{{ $category->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="text-align: center">
                {{ $categories->links('vendor.pagination.bootstrap-5') }}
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
                        url: "/admin/category/" + id,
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
