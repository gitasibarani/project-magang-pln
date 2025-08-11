@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                 <div class="card-title">{{ ucfirst(request()->segment(3)) }} {{ ucfirst(request()->segment(2)) }}</div>
                </div>
                <form action="{{ route('admin.location.update', $location->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="email2">NAMA PRODUK</label>
                                    <select name="product_id" id="" class="form-control">
                                        <option value="">--PILIH--</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                {{ old('product_id', $location->product_id) == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('product_id')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="password">NAMA PEGAWAI</label>
                                    <select name="employee_id" class="form-control">
                                        <option value="">--PILIH--</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}"
                                                {{ old('employee_id', $location->employee_id) == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->identification_number . ' | ' . $employee->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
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
                                    <label for="email2">LOKASI</label>
                                    <input type="text" name="locationName"
                                        class="form-control @error('locationName') is-invalid
                                   @enderror"
                                        value="{{ old('locationName', $location->locationName) }}">
                                    @error('locationName')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">TANGGAL PENYERAHAN</label>
                                    <input type="date"
                                        value="{{ old('distributionDate', $location->distributionDate) }}"
                                        name="distributionDate"
                                        class="form-control @error('distributionDate') is-invalid

                                        @enderror">
                                    @error('distributionDate')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">BUKTI DOKUMEN/BERITA ACARA</label>
                                    <input type="file" name="handoverDocument" class="form-control"
                                        accept="application/pdf">
                                    @error('product_id')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>
                        </div>
                        <div class="card-action">
                            <button class="btn btn-success" type="submit"><i class="fas fa-paper-plane"></i>
                                Submit</button>
                            <a href="{{ url()->previous() }}" class="btn btn-danger">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
