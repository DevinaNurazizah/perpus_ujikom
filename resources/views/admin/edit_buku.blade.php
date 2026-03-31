<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        h2 {
            text-align: center;
            color: #3e2723;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
            color: #6d4c41;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: #8d6e63;
        }

        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background-color: #8d6e63;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #5d4037;
        }

        .error {
            color: #c62828;
            font-size: 13px;
            margin-top: 5px;
        }

        .preview {
            margin-top: 10px;
            width: 100px;
            height: 130px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #8d6e63;
            font-weight: 600;
            transition: 0.3s;
        }

        .back:hover {
            color: #5d4037;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Buku</h2>

    <form action="{{ route('data_buku.update', ['data_buku' => $book->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $book->judul) }}">
        @error('judul') <div class="error">{{ $message }}</div> @enderror

        <label>Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}">
        @error('penulis') <div class="error">{{ $message }}</div> @enderror

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}">
        @error('penerbit') <div class="error">{{ $message }}</div> @enderror

        <label>Tahun</label>
        <input type="number" name="tahun" value="{{ old('tahun', $book->tahun) }}">
        @error('tahun') <div class="error">{{ $message }}</div> @enderror

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $book->stok) }}">
        @error('stok') <div class="error">{{ $message }}</div> @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" style="width: 100%; padding: 8px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc; font-family: inherit;">{{ old('deskripsi', $book->deskripsi) }}</textarea>
        @error('deskripsi') <div class="error">{{ $message }}</div> @enderror

        <label>Gambar Buku (Kosongkan jika tidak diubah)</label>
        <input type="file" name="gambar" accept="image/*" onchange="previewImage(event)">
        @error('gambar') <div class="error">{{ $message }}</div> @enderror

        @if($book->gambar)
            <img src="{{ asset('books/' . rawurlencode($book->gambar)) }}" id="preview" class="preview">
        @else
            <img id="preview" class="preview" style="display:none;">
        @endif

        <button type="submit" class="btn">Update Buku</button>
    </form>

    <a href="{{ route('data_buku.index') }}" class="back">← Kembali ke Data Buku</a>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

</body>
</html>
