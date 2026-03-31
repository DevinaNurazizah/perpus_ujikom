<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        .header-laporan {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #3e2723;
            margin: 0;
        }

        .btn-cetak {
            background-color: #8d6e63;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-cetak:hover {
            background-color: #5d4037;
        }

        h2 {
            color: #3e2723;
            margin-top: 30px;
            border-bottom: 2px solid #efebe9;
            padding-bottom: 10px;
        }

        .container {
            width: 90%;
            margin: auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
            border: 1px solid #efebe9;
        }

        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #5d4037;
        }

        .stat-card .label {
            font-size: 14px;
            color: #6d4c41;
            margin-top: 5px;
        }

        .table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: 1px solid #efebe9;
        }

        .table th {
            background: #5d4037;
            color: white;
            padding: 12px;
            text-align: left;
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid #efebe9;
            color: #2b1d1d;
        }

        .table tr:nth-child(even) {
            background-color: #fdfaf6;
        }

        .table tr:hover {
            background: #efebe9;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-aktif {
            background: #efebe9;
            color: #5d4037;
        }

        .badge-menunggu {
            background: #f1c40f;
            color: #3e2723;
        }

        .badge-ditolak {
            background: #e74c3c;
            color: white;
        }

        .badge-selesai {
            background: #d7ccc8;
            color: #3e2723;
        }

        .rating {
            color: #f1c40f;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-laporan">
        <h1>Cetak Laporan</h1>
        <a href="<?php echo e(route('laporan.cetak')); ?>" target="_blank" class="btn-cetak">
            🖨️ Cetak Laporan Full
        </a>
    </div>

    <!-- Data Koleksi Buku -->
    <h2>Data Koleksi Buku</h2>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $dataBuku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($buku->judul); ?></td>
                <td><?php echo e($buku->penulis); ?></td>
                <td><?php echo e($buku->penerbit); ?></td>
                <td><?php echo e($buku->tahun); ?></td>
                <td><?php echo e($buku->stok); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <!-- Data Peminjaman -->
    <h2>Data Transaksi Peminjaman</h2>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $dataPeminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($p->user->name ?? 'User dihapus'); ?></td>
                <td><?php echo e($p->buku->judul ?? 'Buku dihapus'); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y')); ?></td>
                <td>
                    <span class="badge <?php echo e($p->status == 'dipinjam' ? 'badge-aktif' : ($p->status == 'menunggu' ? 'badge-menunggu' : 'badge-ditolak')); ?>">
                        <?php echo e(ucfirst($p->status)); ?>

                    </span>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" style="text-align: center;">Belum ada data peminjaman aktif</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Data Pengembalian -->
    <h2>Data Transaksi Pengembalian</h2>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $dataPengembalian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($p->user->name ?? 'User dihapus'); ?></td>
                <td><?php echo e($p->buku->judul ?? 'Buku dihapus'); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y')); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y')); ?></td>
                <td>
                    <span class="badge badge-selesai">Dikembalikan</span>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" style="text-align: center;">Belum ada data pengembalian</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/laporan.blade.php ENDPATH**/ ?>