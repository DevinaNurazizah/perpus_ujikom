<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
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

        .btn-tambah {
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
            background: #efebe9;
        }

        .status-menunggu {
            background: #f1c40f;
            color: #3e2723;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-ditolak {
            background: #e74c3c;
            color: white;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .status-dipinjam {
            background: #27ae60;
            color: white;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .status-dikembalikan {
            background: #8d6e63;
            color: white;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .btn-setuju {
            background: #27ae60;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-setuju:hover {
            background: #219150;
        }

        .btn-tolak {
            background: #e67e22;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-tolak:hover {
            background: #d35400;
        }

        .btn-cetak {
            background: #2c3e50;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-cetak:hover {
            background: #1a252f;
        }

        .btn-edit {
            background: #8d6e63;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background: #5d4037;
        }

        .btn-hapus {
            background: #c62828;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            background: #b71c1c;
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
    <h1>Data Peminjaman</h1>
    
    <a href="/data_peminjaman/create" class="btn-tambah">+ Tambah Peminjaman</a>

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
            <?php $__empty_1 = true; $__currentLoopData = $peminjamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $peminjaman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($peminjaman->user->name); ?></td>
                <td><?php echo e($peminjaman->buku->judul); ?></td>
                <td><?php echo e(\Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y')); ?></td>
                <td><?php echo e($peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y') : '-'); ?></td>
                <td>
                    <?php if($peminjaman->status == 'menunggu'): ?>
                        <span class="status-menunggu">Menunggu Konfirmasi</span>
                    <?php elseif($peminjaman->status == 'dipinjam'): ?>
                        <span class="status-dipinjam">Dipinjam</span>
                    <?php elseif($peminjaman->status == 'dikembalikan'): ?>
                        <span class="status-dikembalikan">Dikembalikan</span>
                    <?php elseif($peminjaman->status == 'ditolak'): ?>
                        <span class="status-ditolak">Ditolak</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($peminjaman->status == 'menunggu'): ?>
                        <form action="<?php echo e(route('data_peminjaman.setuju', $peminjaman->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-setuju" onclick="return confirm('Setujui peminjaman ini?')">Setuju</button>
                        </form>
                        <form action="<?php echo e(route('data_peminjaman.tolak', $peminjaman->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-tolak" onclick="return confirm('Tolak peminjaman ini?')">Tolak</button>
                        </form>
                    <?php endif; ?>

                    <?php if($peminjaman->status == 'dipinjam' || $peminjaman->status == 'dikembalikan'): ?>
                        <a href="<?php echo e(route('data_peminjaman.cetak_single', $peminjaman->id)); ?>" target="_blank" class="btn-cetak">Cetak</a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('data_peminjaman.edit', $peminjaman->id)); ?>" class="btn-edit">Edit</a>
                    
                    <form action="<?php echo e(route('data_peminjaman.destroy', $peminjaman->id)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="empty">Belum ada data peminjaman</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/data_peminjaman.blade.php ENDPATH**/ ?>