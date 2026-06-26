<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .content {
            padding: 30px 20px;
        }

        .alert-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .alert-box strong {
            color: #856404;
        }

        .product-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border: 1px solid #dee2e6;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: 600;
            color: #495057;
            width: 40%;
        }

        .value {
            color: #212529;
            text-align: right;
            width: 60%;
        }

        .expiration-warning {
            color: #dc3545;
            font-weight: bold;
            font-size: 18px;
        }

        .days-left {
            display: inline-block;
            background-color: #dc3545;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
            margin-top: 10px;
        }

        .action-section {
            text-align: center;
            margin: 30px 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #667eea;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            margin: 10px 5px;
        }

        .btn:hover {
            background-color: #5568d3;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #6c757d;
        }

        .important-note {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Pemberitahuan Aset Akan Expired</h1>
        </div>

        <div class="content">
            <p>Halo Administrator,</p>

            <p>Kami ingin menginformasikan bahwa ada aset dalam sistem inventaris Anda yang akan segera mencapai tanggal
                ekspirasi. Silakan review dan ambil tindakan yang diperlukan.</p>

            <div class="alert-box">
                <strong>⏰ Perhatian:</strong> Aset ini akan expired dalam waktu singkat. Pastikan untuk meninjau dan
                memperbarui status aset sebelum tanggal ekspirasi.
            </div>

            <div class="product-info">
                <div class="info-row">
                    <div class="label">Kode Produk:</div>
                    <div class="value"><strong>{{ $product->product_code }}</strong></div>
                </div>

                <div class="info-row">
                    <div class="label">Nama Aset:</div>
                    <div class="value"><strong>{{ $product->name }}</strong></div>
                </div>

                <div class="info-row">
                    <div class="label">Kategori:</div>
                    <div class="value">{{ $product->category?->name ?? 'N/A' }}</div>
                </div>

                <div class="info-row">
                    <div class="label">Lokasi:</div>
                    <div class="value">{{ $product->location?->name ?? 'N/A' }}</div>
                </div>

                <div class="info-row">
                    <div class="label">Tanggal Penambahan:</div>
                    <div class="value">
                        @if ($product->date_product_add)
                            {{ is_string($product->date_product_add) ? \Carbon\Carbon::parse($product->date_product_add)->format('d M Y') : $product->date_product_add->format('d M Y') }}
                        @else
                            -
                        @endif
                    </div>
                </div>

                <div class="info-row">
                    <div class="label">Tanggal Expired:</div>
                    <div class="value">
                        <strong>
                            @if ($product->expiration_date)
                                {{ is_string($product->expiration_date) ? \Carbon\Carbon::parse($product->expiration_date)->format('d M Y') : $product->expiration_date->format('d M Y') }}
                            @else
                                -
                            @endif
                        </strong>
                    </div>
                </div>

                <div class="info-row">
                    <div class="label">Status:</div>
                    <div class="value">
                        <span
                            style="background-color: #28a745; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px;">
                            {{ ucfirst($product->status) }}
                        </span>
                    </div>
                </div>

                @if ($daysRemaining)
                    <div class="info-row">
                        <div class="label">Sisa Hari:</div>
                        <div class="value">
                            <span class="days-left">{{ $daysRemaining }} Hari</span>
                        </div>
                    </div>
                @endif
            </div>

            <div class="important-note">
                <strong>Tindakan yang Diperlukan:</strong>
                <ul style="margin: 10px 0;">
                    <li>Periksa kondisi aset secara fisik</li>
                    <li>Tentukan apakah aset perlu diperpanjang atau dibuang</li>
                    <li>Perbarui status aset di sistem segera</li>
                    <li>Jika aset dapat diperpanjang, gunakan fitur perpanjangan aset</li>
                </ul>
            </div>

            <div class="action-section">
                <a href="{{ config('app.url') }}/admin/repair" class="btn">Lihat Aset</a>
            </div>

            <p>Terima kasih telah memperhatikan manajemen inventaris yang baik.</p>

            <p style="color: #6c757d; font-size: 13px;">
                Regards,<br>
                Sistem Notifikasi Inventaris
            </p>
        </div>

        <div class="footer">
            <p>Ini adalah email otomatis dari sistem Inventaris. Mohon tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} Sistem Inventaris. Semua hak dilindungi.</p>
        </div>
    </div>
</body>

</html>
