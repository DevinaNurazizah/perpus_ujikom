<!DOCTYPE html>
<html>
<head>
    <title>Data Ulasan</title>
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
            text-align: left;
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

        .rating {
            color: #f1c40f;
            font-weight: bold;
        }

        .btn-edit {
            background-color: #8d6e63;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
            margin-right: 5px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #5d4037;
        }

        .btn-delete {
            background-color: #c62828;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background-color: #b71c1c;
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="top-bar">
        <h1>Data Ulasan</h1>
        <a href="<?php echo e(route('data_ulasan.create')); ?>" class="btn-tambah">
            + Tambah Ulasan
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Buku</th>
                <th>Ulasan</th>
                <th>Rating</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $ulasans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ulasan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($ulasan->user->name); ?></td>
                <td><?php echo e($ulasan->buku->judul); ?></td>
                <td><?php echo e($ulasan->ulasan); ?></td>
                <td class="rating">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <?php if($i <= $ulasan->rating): ?>
                            ★
                        <?php else: ?>
                            ☆
                        <?php endif; ?>
                    <?php endfor; ?>
                    (<?php echo e($ulasan->rating); ?>/5)
                </td>
                <td>
                    <a href="<?php echo e(route('data_ulasan.edit', $ulasan->id)); ?>" class="btn-edit">Edit</a>
                    <form action="<?php echo e(route('data_ulasan.destroy', $ulasan->id)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="empty">Belum ada data ulasan</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/data_ulasan.blade.php ENDPATH**/ ?>