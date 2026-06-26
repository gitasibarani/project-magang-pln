@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">{{ ucfirst(request()->segment(3)) }} {{ ucfirst(request()->segment(2)) }}</div>
                </div>
                <form action="{{ route('admin.product.update', $product->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">NAMA BARANG</label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $product->name) }}" placeholder="Masukkan Nama barang">
                                    @error('name')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <input type="hidden" value="{{ $product->product_code }}" name="product_code"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="password">KATEGORI BARANG</label>
                                    <select name="category_id" id="" class="form-control">
                                        <option value="">--PILIH--</option>
                                        @foreach ($categories as $category)
                                            @if ($category->id == $product->category_id)
                                                <option value="{{ $category->id }}" selected>
                                                    {{ $category->name }}</option>
                                            @else
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">GAMBAR BARANG</label>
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
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">EXPIRED BARANG</label>
                                    <input type="date" name="expiration_date"
                                        class="form-control @error('expiration_date') is-invalid @enderror"
                                        value="{{ old('expiration_date', optional($product->expiration_date)->format('Y-m-d')) }}"
                                        readonly>
                                    @error('expiration_date')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="alert alert-danger py-1 px-2 mt-2" role="alert"
                                        style="font-size: 0.85rem;">
                                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Tidak diperkenankan
                                        mengubah data expired barang!
                                    </div>
                                </div>

                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="password">STATUS</label>
                                    <select name="status" id="" class="form-control">
                                        <option value="">--PILIH--</option>
                                        <option value="active"
                                            {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>AKTIF
                                        </option>
                                        <option value="expired"
                                            {{ old('status', $product->status) == 'expired' ? 'selected' : '' }}>EXPIRED
                                        </option>
                                        <option value="disposed"
                                            {{ old('status', $product->status) == 'disposed' ? 'selected' : '' }}>
                                            PEMUSNAHAN</option>
                                    </select>

                                </div>
                            </div>

                            <div class="col-4">
                                <div class="form-group">
                                    <label for="email2">HARGA BARANG</label>
                                    <input type="text" name="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $product->price) }}" placeholder="Masukkan Harga barang">
                                    @error('price')
                                        <div class="invalid-feedback" style="display: block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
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
