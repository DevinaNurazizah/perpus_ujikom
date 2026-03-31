<!DOCTYPE html>
<html>
<head>
    <title>Data Pengembalian</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 95%;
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

        .btn-kembali {
            background-color: #8d6e63;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .btn-kembali:hover {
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
            background: #efebe9;
        }

        .status-dikembalikan {
            background: #8d6e63;
            color: white;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .btn-cetak {
            background: #2c3e50;
            color: white;
            padding: 4px 10px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-cetak:hover {
            background: #1a252f;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #6d4c41;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Data Pengembalian</h1>
    
    <a href="/data_peminjaman" class="btn-kembali">← Kembali ke Peminjaman</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pengembalian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($p->user->name); ?></td>
                <td><?php echo e($p->buku->judul); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y')); ?></td>
                <td><?php echo e($p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') : '-'); ?></td>
                <td>
                    <span class="status-dikembalikan">Dikembalikan</span>
                </td>
                <td>
                    <a href="<?php echo e(route('data_peminjaman.cetak_single', $p->id)); ?>" target="_blank" class="btn-cetak">Cetak Bukti</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="empty">Belum ada data pengembalian</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/data_pengembalian.blade.php ENDPATH**/ ?>