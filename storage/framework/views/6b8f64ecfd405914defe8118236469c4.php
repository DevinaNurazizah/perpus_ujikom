<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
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

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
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
    <h1>Edit Kategori</h1>

    <form action="<?php echo e(route('data_kategori.update', ['kategori' => $kategori->id])); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="form-group">
            <label for="nama">Nama Kategori</label>
            <input type="text" name="nama" id="nama" value="<?php echo e($kategori->nama); ?>" required>
        </div>

        <button type="submit" class="btn-simpan">Update</button>
        <a href="/data_kategori" class="btn-kembali">Kembali</a>
    </form>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/edit_kategori.blade.php ENDPATH**/ ?>