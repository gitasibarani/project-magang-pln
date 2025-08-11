@extends('layouts.app')

@section('content')
    {{-- <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">{{ getPageTitle() }}</h3>
            </div>

        </div> --}}
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.permission.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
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
                        <th scope="col" style="text-align: center;width: 10%">#</th>
                        <th scope="col">Permission</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissions as $no => $permission)
                        <tr>
                            <td style="text-align: center;width: 10%">
                                {{ ++$no + ($permissions->currentPage() - 1) * $permissions->perPage() }}</td>
                            <td>{{ $permission->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="text-align: center">
                {{ $permissions->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
    {{-- </div> --}}
@endsection
