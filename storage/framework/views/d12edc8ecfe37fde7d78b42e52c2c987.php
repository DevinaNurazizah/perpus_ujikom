<!DOCTYPE html>
<html>
<head>
    <title>Data Petugas</title>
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

        .btn-hapus {
            background-color: #c62828;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            background-color: #b71c1c;
        }
    </style>
</head>
<body>

<div class="container">
    
    <div class="top-bar">
        <h1>Data Petugas</h1>
        <a href="/data_petugas/create" class="btn-tambah">
            + Tambah Petugas
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($p->name); ?></td>
                <td><?php echo e($p->email); ?></td>
                <td>
                    <a href="/data_petugas/<?php echo e($p->id); ?>/edit" class="btn-edit">Edit</a>
                    <form action="/data_petugas/<?php echo e($p->id); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="4" class="empty">Belum ada data petugas</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/data_petugas.blade.php ENDPATH**/ ?>