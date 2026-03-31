<!DOCTYPE html>
<html>
<head>
    <title>Buku Berhasil Disimpan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 400px;
        }

        h2 {
            color: #2e7d32;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #2e7d32;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #1b5e20;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>✅ Buku Berhasil Disimpan!</h2>
    <p>Data buku telah masuk ke database.</p>

    <a href="{{ route('data_buku.index') }}" class="btn">
        Kembali ke Data Buku
    </a>
</div>

</body>
</html>