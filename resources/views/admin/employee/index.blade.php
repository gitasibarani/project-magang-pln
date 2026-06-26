@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.employee.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
                        @can('employees.create')
                            <div class="input-group-prepend">
                                <a href="{{ route('admin.employee.create') }}" class="btn btn-primary"
                                    style="padding-top: 10px;"><i class="fa fa-plus-circle"></i> TAMBAH</a>
                            </div>
                        @endcan
                        <input type="text" class="form-control" name="q"
                            placeholder="cari berdasarkan nama pegawai">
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
                        <th scope="col" style="text-align: center;width: 10%">GAMBAR</th>
                        <th scope="col">NO PEGAWAI</th>
                        <th scope="col">NAMA PEGAWAI</th>
                        <th scope="col">JENIS KELAMIN</th>
                        <th scope="col">NOMOR TELEPON</th>
                        <th scope="col">JABATAN</th>
                        <th scope="col">ALAMAT</th>
                        <th scope="col" style="text-align: center;width: 10%"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $no => $employee)
                        <tr>
                            <td style="text-align: center;width: 10%">
                                {{ ++$no + ($employees->currentPage() - 1) * $employees->perPage() }}</td>
                            <td><img src="{{ $employee->image }}" alt="" srcset="" width="50%"></td>
                            <td>{{ $employee->identification_number }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->gender }}</td>
                            <td>{{ $employee->phone }}</td>
                            <td>{{ $employee->jobDesk }}</td>
                            <td>{{ $employee->address }}</td>
                            <td>
                                @can('employees.edit')
                                    <a href="{{ route('admin.employee.edit', $employee->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa fa-pencil-alt"></i>
                                    </a>
                                @endcan

                                @can('employees.delete')
                                    <button onClick="Delete(this.id)" class="btn btn-sm btn-danger" id="{{ $employee->id }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="text-align: center">
                {{ $employees->links('vendor.pagination.bootstrap-5') }}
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
                        url: "/admin/employee/" + id,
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
