<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            text-transform: uppercase;
        }
        .section {
            margin-bottom: 40px;
        }
        .section h2 {
            background-color: #eee;
            padding: 5px 10px;
            border-left: 5px solid #000;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
        .btn-print {
            background-color: #2e7d32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <a href="/laporan" class="btn-print">Kembali ke Laporan</a>
        <button onclick="window.print()" class="btn-print">Cetak Laporan</button>
    </div>

    <div class="header">
        <h1>Laporan Perpustakaan Digital</h1>
        <p>Jl. Pendidikan No. 123, Kota Anda | Telp: (021) 12345678</p>
        <p>
            Laporan: 
            <?php if($type == 'buku'): ?> Data Koleksi Buku 
            <?php elseif($type == 'peminjaman'): ?> Data Transaksi Peminjaman 
            <?php elseif($type == 'pengembalian'): ?> Data Transaksi Pengembalian 
            <?php else: ?> Keseluruhan 
            <?php endif; ?>
        </p>
        <p>Tanggal Cetak: <?php echo e(date('d-m-Y H:i')); ?></p>
    </div>

    <!-- DATA BUKU -->
    <?php if($type == 'all' || $type == 'buku'): ?>
    <div class="section">
        <h2>1. Data Koleksi Buku</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Judul Buku</th>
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
    </div>
    <?php endif; ?>

    <!-- DATA PEMINJAMAN -->
    <?php if($type == 'all' || $type == 'peminjaman'): ?>
    <div class="section">
        <h2><?php echo e($type == 'all' ? '2.' : '1.'); ?> Data Transaksi Peminjaman</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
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
                    <td><?php echo e(ucfirst($p->status)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data peminjaman aktif</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <!-- DATA PENGEMBALIAN -->
    <?php if($type == 'all' || $type == 'pengembalian'): ?>
    <div class="section">
        <h2><?php echo e($type == 'all' ? '3.' : '1.'); ?> Data Transaksi Pengembalian</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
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
                    <td>Dikembalikan</td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data pengembalian</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <div class="footer">
        <p>Dicetak pada: <?php echo e(date('d F Y')); ?></p>
        <br><br><br>
        <p>( .................................... )</p>
        <p>Petugas Perpustakaan</p>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/cetak_laporan.blade.php ENDPATH**/ ?>