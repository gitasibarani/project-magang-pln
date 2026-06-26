@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">{{ ucfirst(request()->segment(3)) }} {{ ucfirst(request()->segment(2)) }}</div>
                </div>
                <form action="{{ route('admin.repair.update', $repair->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="email2">KODE</label>
                                    <select name="product_id" id="" class="form-control">
                                        <option value="">--PILIH--</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}"
                                                {{ old('product_id', $repair->product_id) == $repair->id ? 'selected' : '' }}>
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
                                    <label for="email2">TANGGAL PERBAHARUAN</label>
                                    <input type="date" value="{{ old('repaired_date', $repair->repaired_date) }}"
                                        name="repaired_date"
                                        class="form-control @error('repaired_date') is-invalid

                                        @enderror">
                                    @error('repaired_date')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="condition">KONDISI PRODUK</label>
                                    <select name="condition" id="condition" class="form-control @error('condition') is-invalid @enderror">
                                        <option value="">--PILIH--</option>
                                        <option value="rusak_ringan" {{ old('condition', $repair->condition) == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                        <option value="rusak_sedang" {{ old('condition', $repair->condition) == 'rusak_sedang' ? 'selected' : '' }}>Rusak Sedang</option>
                                        <option value="rusak_berat" {{ old('condition', $repair->condition) == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                                    </select>
                                    @error('condition')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="password">DIPERBAHARUI OLEH</label>
                                    <input name="repaired_by" id="" cols="30" rows="5"
                                        class="form-control @error('repaired_by') is-invalid
                                        @enderror"
                                        value="{{ old('repaired_by', $repair->repaired_by) }}">
                                    @error('repaired_by')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-group">
                                    <label for="description">KETERANGAN</label>
                                    <textarea name="description" id="description" cols="30" rows="5"
                                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $repair->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-3">
                                <div class="form-group">
                                    <label for="email2">DOKUMEN SERAH TERIMA</label>
                                    <input type="file" name="document" class="form-control" accept="application/pdf">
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
