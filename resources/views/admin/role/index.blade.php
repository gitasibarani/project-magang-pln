@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.role.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
                        @can('roles.create')
                            <div class="input-group-prepend">
                                <a href="{{ route('admin.role.create') }}" class="btn btn-primary" style="padding-top: 10px;"><i
                                        class="fa fa-plus-circle"></i> TAMBAH</a>
                            </div>
                        @endcan
                        <input type="text" class="form-control" name="q"
                            placeholder="cari berdasarkan nama permissions">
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
                        <th scope="col" style="text-align: center;width: 10%">NO</th>
                        <th scope="col" style="text-align: center;width: 10%">NAMA ROLE</th>
                        <th scope="col">PERMISSIONS</th>
                        <th scope="col" style="text-align: center;width: 10%"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $no => $role)
                        <tr>
                            <td style="text-align: center;width: 10%">
                                {{ ++$no + ($roles->currentPage() - 1) * $roles->perPage() }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                @foreach ($role->getPermissionNames() as $permission)
                                    <span class="badge badge-danger">{{ $permission }}</span>
                                @endforeach
                            </td>
                            <td>
                                @can('roles.edit')
                                    <a href="{{ route('admin.role.edit', $role->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>
                                @endcan

                                @can('roles.delete')
                                    <button onClick="Delete(this.id)" class="btn btn-sm btn-danger" id="{{ $role->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="text-align: center">
                {{ $roles->links('vendor.pagination.bootstrap-5') }}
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
                        url: "/admin/role/" + id,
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
