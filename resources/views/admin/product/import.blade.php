@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Import Produk (Excel)</div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('admin.product.import.process') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="file">Pilih file Excel (.xlsx .xls .csv)</label>
                                <input type="file" name="file" id="file" class="form-control" required>
                                @error('file')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Import</button>
                        </form>

                        <hr>
                        <p>Contoh kolom yang didukung (header): <code>Nama Barang, Kategori, Tanggal Kadaluarsa, Status,
                                Harga</code></p>
                        <p><a href="{{ route('admin.product.import.template') }}"
                                class="btn btn-sm btn-outline-secondary">Download template</a></p>

                        @if (session('import_failures'))
                            <div class="mt-3">
                                <h5>Baris yang gagal:</h5>
                                <ul class="list-group">
                                    @foreach (session('import_failures') as $f)
                                        <li class="list-group-item">
                                            <strong>Baris:</strong> {{ $f['row'] ?? '-' }}
                                            <br>
                                            <strong>Errors:</strong>
                                            <ul>
                                                @foreach ($f['errors'] as $err)
                                                    <li>{{ $err }}</li>
                                                @endforeach
                                            </ul>
                                            <strong>Values:</strong>
                                            <pre style="margin:0">{{ json_encode($f['values'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
