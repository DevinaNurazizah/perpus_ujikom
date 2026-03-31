<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        h1 {
            color: #3e2723;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #6d4c41;
            font-weight: 500;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #8d6e63;
        }

        .btn-simpan {
            background-color: #8d6e63;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            background-color: #5d4037;
        }

        .btn-kembali {
            color: #8d6e63;
            text-decoration: none;
            margin-right: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-kembali:hover {
            color: #5d4037;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Peminjaman</h1>

    <form id="formPeminjaman" action="{{ route('data_peminjaman.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="user_id">Pilih User</label>
            <select name="user_id" id="user_id" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="buku_id">Pilih Buku</label>
            <select name="buku_id" id="buku_id" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}">{{ $book->judul }} (Stok: {{ $book->stok }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" required>
        </div>

        <div class="form-group">
            <label for="tanggal_kembali">Tanggal Kembali (Opsional)</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali">
        </div>

        <button type="submit" class="btn-simpan">Simpan</button>
        <a href="/data_peminjaman" class="btn-kembali">Kembali</a>
    </form>
</div>

<script>
    document.getElementById('formPeminjaman').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const userName = document.getElementById('user_id').options[document.getElementById('user_id').selectedIndex].text;
        const bookName = document.getElementById('buku_id').options[document.getElementById('buku_id').selectedIndex].text;

        Swal.fire({
            title: 'Konfirmasi Peminjaman',
            html: `Yakin ingin meminjamkan buku <b>${bookName}</b> kepada <b>${userName}</b>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#8d6e63',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
</script>

</body>
</html>
