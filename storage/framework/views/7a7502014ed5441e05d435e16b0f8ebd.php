<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #3e2723;
            margin: 0;
        }

        .container {
            width: 90%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-tambah {
            background-color: #8d6e63;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-tambah:hover {
            background-color: #5d4037;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #5d4037;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #efebe9;
        }

        tr:nth-child(even) {
            background-color: #fdfaf6;
        }

        tr:hover {
            background-color: #efebe9;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #6d4c41;
        }

        .img-buku {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="top-bar">
        <h1>Data Buku</h1>
        <a href="<?php echo e(route('data_buku.create')); ?>" class="btn-tambah">
            + Tambah Buku
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>
                    <?php if($book->gambar): ?>
                        <img src="<?php echo e(asset('books/' . rawurlencode($book->gambar))); ?>" class="img-buku">
                    <?php else: ?>
                        Tidak ada
                    <?php endif; ?>
                </td>
                <td><?php echo e($book->judul); ?></td>
                <td><?php echo e($book->penulis); ?></td>
                <td><?php echo e($book->penerbit); ?></td>
                <td><?php echo e($book->tahun); ?></td>
                <td><?php echo e($book->stok); ?></td>
                <td style="max-width: 200px; font-size: 11px; text-align: left;"><?php echo e(Str::limit($book->deskripsi, 100)); ?></td>
                <td>
                    <a href="<?php echo e(route('data_buku.edit', ['data_buku' => $book->id])); ?>" style="background: #3498db; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;">Edit</a>
                    <form action="<?php echo e(route('data_buku.destroy', ['data_buku' => $book->id])); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="8" class="empty">Belum ada data buku</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/books.blade.php ENDPATH**/ ?>