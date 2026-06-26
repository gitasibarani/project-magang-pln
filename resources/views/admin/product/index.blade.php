@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <form action="{{ route('admin.product.index') }}" method="GET">
                <div class="form-group">
                    <div class="input-group mb-3">
                        @can('products.create')
                            <div class="input-group-prepend">
                                <a href="{{ route('admin.product.create') }}" class="btn btn-primary" style="padding-top: 10px;"><i
                                        class="fa fa-plus-circle"></i> TAMBAH</a>
                            </div>
                            <div class="input-group-prepend" style="margin-left:8px;">
                                <a href="{{ route('admin.product.import') }}" class="btn btn-secondary"
                                    style="padding-top: 10px;"><i class="fa fa-file-import"></i> IMPORT</a>
                            </div>
                        @endcan
                        <input type="text" class="form-control" name="q"
                            placeholder="cari berdasarkan nama BARANG"
                            value="{{ request('q') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> CARI
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body">
            <div style="overflow-x: auto">
                <table class="table table-head-bg-success table-responsive table-striped">
                    <thead>
                        <tr>
                            <th scope="col" style="text-align: center;width: 2%">NO</th>
                            <th scope="col">KODE</th>
                            <th scope="col">QRCODE</th>
                            <th scope="col">NAMA BARANG</th>
                            <th scope="col">KATEGORI</th>
                            <th scope="col">TGL MASUK</th>
                            {{-- <th scope="col">TGL EXPIRED</th>
                        <th scope="col">DITAMBAHKAN OLEH</th> --}}
                            {{-- <th scope="col" style="text-align: center">IMAGE BARANG</th> --}}
                            <th scope="col">STATUS</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $no => $product)
                            <tr>
                                <td style="text-align: center">
                                    {{ ++$no + ($products->currentPage() - 1) * $products->perPage() }}
                                </td>
                                <td>{{ $product->product_code }}</td>
                                <td>
                                    @php
                                        $lastRepair = $product->repairs->sortByDesc('repaired_date')->first();
                                        $text =
                                            'Nama Barang : ' .
                                            ($product->name ?? '-') .
                                            "\n" .
                                            'Tgl Expired : ' .
                                            ($product->expiration_date ?? '-') .
                                            "\n" .
                                            'Tgl Pembaruan : ' .
                                            ($lastRepair->repaired_date ?? '-') .
                                            "\n" .
                                            'Diperbarui Oleh : ' .
                                            ($lastRepair->repaired_by ?? '-') .
                                            "\n" .
                                            'Keterangan : ' .
                                            ($lastRepair->description ?? '-');
                                    @endphp

                                    @php
                                        $url = route('admin.product.qrshow', $product->id);
                                    @endphp
                                    {!! QrCode::encoding('UTF-8')->size(100)->generate($url) !!}
                                </td>
                                </td>
                                </td>
                                <td> {{ $product->name }}</td>
                                <td> {{ $product->category->name }} </td>
                                <td> {{ TanggalID($product->date_product_add) }}</td>
                                {{-- <td> {{ TanggalID($product->expiration_date) }}</td>
                            <td> {{ $product->user->name }}</td> --}}
                                {{-- <td style="text-align: center">
                                <img src="{{ $product->image }}" alt="" srcset="" width="50px">
                            </td> --}}
                                <td>
                                    @if ($product->status == 'active')
                                        <span class="badge badge-success">{{ $product->status }}</span>
                                    @else
                                        <span class="badge badge-danger">{{ $product->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    @can('products.edit')
                                        <a href="{{ route('admin.product.edit', $product->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fa fa-pencil-alt"></i>
                                        </a>
                                    @endcan

                                    @can('products.delete')
                                        <button onClick="Delete(this.id)" class="btn btn-sm btn-danger"
                                            id="{{ $product->id }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    @endcan

                                    @can('products.print')
                                        <a href="{{ route('admin.product.print', $product->id) }}"class="btn btn-sm btn-info"
                                            target="_blank" title="Cetak QR Code">
                                            <i class="fa fa-print"></i>
                                        </a>
                                    @endcan
                                    <!-- Tombol detail ditampilkan tanpa syarat -->
                                    <a href="{{ route('admin.product.show', $product->id) }}" class="btn btn-sm btn-info"
                                        title="Detail">
                                        <i class="fa fa-info-circle"></i>
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="text-align: center">
                    {{ $products->links('vendor.pagination.bootstrap-5') }}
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
                            url: "/admin/product/" + id,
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
