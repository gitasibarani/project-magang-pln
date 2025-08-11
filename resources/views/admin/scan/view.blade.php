<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        .card {
            max-width: 400px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .item {
            margin-bottom: 10px;
        }
        .item label {
            font-weight: bold;
            color: #555;
        }
        .item span {
            display: block;
            color: #222;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Informasi Barang</h2>

    @foreach ($data as $key => $value)
        <div class="item">
            <label>{{ $key }}</label>
            <span>{{ $value }}</span>
        </div>
    @endforeach

</div>

</body>
</html>
