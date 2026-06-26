<!DOCTYPE html>
<html>

<head>
    <title>Cetak QR Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
        }

        .no-print {
            margin-top: 20px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <h2>QR Code Produk: {{ $product->name }}</h2>
    <p>Kode: {{ $product->product_code }}</p>

    <div>
        {!! QrCode::encoding('UTF-8')->size(200)->generate(route('admin.product.qrshow', $product->id)) !!}
    </div>

    <div class="no-print">
        <button onclick="window.print()">Cetak Sekarang</button>
    </div>
</body>

</html>
