<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Biodata Mahasiswa</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f3f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 {
            text-align: center;
            color: #4f46e5;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: #f8fafc;
            border-left: 4px solid #4f46e5;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .info-item {
            font-size: 14px;
            color: #1e293b;
            line-height: 1.7;
        }
        .info-item strong {
            color: #0f172a;
        }
        .btn-back {
            display: block;
            width: 100%;
            text-align: center;
            padding: 11px;
            background-color: #4f46e5;
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .btn-back:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Biodata Mahasiswa</h1>

        <div class="info-box">
            <div class="info-item"><strong>Nama:</strong> {{ $nama }}</div>
            <div class="info-item"><strong>NIM:</strong> {{ $nim }}</div>
        </div>

        <a href="{{ route('biodata.form') }}" class="btn-back">Kembali</a>
    </div>
</body>
</html>
