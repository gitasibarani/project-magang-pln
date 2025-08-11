@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Edit request()->segment(2)
                    </div>
                </div>
                <form action="{{ route('admin.employee.update', $employee->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">IMAGE PROFIL</label>
                                    <input type="file" name="image"
                                        class="form-control @error('image') is-invalid @enderror"
                                        value="{{ old('image') }}">
                                    @error('image')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">NO PEGAWAI</label>
                                    <input type="text" name="identification_number"
                                        value="{{ $employee->identification_number }}"
                                        class="form-control @error('identification_number') is-invalid @enderror"
                                        value="{{ old('identification_number') }}" placeholder="Masukkan No pegawai">
                                    @error('identification_number')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">NAMA PEGAWAI</label>
                                    <input type="text" name="name" value="{{ $employee->name }}"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        placeholder="Masukkan Nama pegawai">
                                    @error('name')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">JENIS KELAMIN</label>
                                    <select name="gender"
                                        class="form-select form-control @error('gender') is-invalid @enderror"">
                                        <option value="">--PILIH--</option>
                                        <option value="pria"
                                            {{ old('gender', $employee->gender ?? '') == 'pria' ? 'selected' : '' }}>PRIA
                                        </option>
                                        <option value="wanita"
                                            {{ old('gender', $employee->gender ?? '') == 'wanita' ? 'selected' : '' }}>
                                            WANITA</option>
                                    </select>
                                    @error('gender')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">NO HP/WA</label>
                                    <input type="text" name="phone" value="{{ $employee->phone }}"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        value="{{ old('phone') }}" placeholder="Masukkan No HP/WA">
                                    @error('phone')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">JABATAN</label>
                                    <input type="text" name="jobDesk" value="{{ $employee->jobDesk }}"
                                        class="form-control @error('jobDesk') is-invalid @enderror"
                                        value="{{ old('jobDesk') }}" placeholder="Masukkan Jabatan">
                                    @error('jobDesk')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email2">ALAMAT</label>
                            <textarea name="address" id="" cols="30" rows="10"
                                class="form-control @error('address') is-invalid @enderror">{{ old('address', $employee->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback" style="display: block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="card-action">
                            <button class="btn btn-success" type="submit"><i class="fas fa-paper-plane"></i>
                                Submit</button>
                            <a href="{{ url()->previous() }}" class="btn btn-danger">
                            <i class="fas fa-times"></i> Cancel
                        </a>ss
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
