@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Edit {{ ucfirst(Request::segment(2)) }} ID : {{ ucfirst(Request::segment(3)) }}
                    </div>
                </div>
                <form action="{{ route('admin.role.update', $role->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group">
                                <label for="email2">NAMA ROLE</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $role->name) }}" placeholder="Masukkan Nama Role">
                                @error('name')
                                    <div class="invalid-feedback" style="display: block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group">
                                <label for="password">PERMISSIONS</label>
                                <br>
                                @foreach ($permissions as $permission)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" @if ($role->permissions->contains($permission)) checked @endif
                                            type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                                        <label class="form-check-label" for="check-{{ $permission->id }}">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="card-action">
                        <button class="btn btn-success" type="submit"><i class="fas fa-paper-plane"></i> Submit</button>
                        <a href="{{ url()->previous() }}" class="btn btn-danger">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
