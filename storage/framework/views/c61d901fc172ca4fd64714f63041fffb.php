<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengembalian - User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #fdfaf6;
        }

        .navbar {
            background: #1a1110;
            color: #fff;
            padding: 0 50px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            font-size: 24px;
            color: #c2a371;
            font-weight: 700;
        }

        .navbar .menu {
            display: flex;
            gap: 10px;
        }

        .navbar .menu a {
            padding: 8px 16px;
            color: #d7ccc8;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .navbar .menu a:hover,
        .navbar .menu a.active {
            background: #5d4037;
            color: #fff;
        }

        .navbar .user-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logout-btn {
            background: #e74c3c;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .main {
            width: 100%;
        }

        .topbar {
            background: #fff;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #efebe9;
        }

        .topbar h1 {
            font-size: 20px;
            color: #3e2723;
        }

        .topbar form button {
            background: #e74c3c;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .content {
            padding: 30px;
        }

        .content h2 {
            color: #3e2723;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border: 1px solid #efebe9;
        }

        th {
            background: #5d4037;
            color: #fff;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #efebe9;
            color: #2b1d1d;
        }

        tr:nth-child(even) {
            background-color: #fdfaf6;
        }

        tr:hover {
            background: #efebe9;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-dikembalikan {
            background: #d7ccc8;
            color: #3e2723;
        }

        .btn-ulasan {
            background: #c2a371;
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-ulasan:hover {
            background: #b08d58;
        }

        .btn-cetak {
            background: #8d6e63;
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
            transition: 0.3s;
        }

        .btn-cetak:hover {
            background: #5d4037;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6d4c41;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h2>DigiLibrary</h2>
    <div class="menu">
        <a href="/user/dashboard">Dashboard</a>
        <a href="/user/buku">Katalog Buku</a>
        <a href="/user/peminjaman">Peminjaman Saya</a>
        <a href="/user/pengembalian" class="active">Riwayat Pengembalian</a>
        <a href="/user/ulasan">Ulasan Buku</a>
    </div>
    <div class="user-actions">
        <span style="color: #d7ccc8; font-size: 14px;"><?php echo e(auth()->user()->name); ?></span>
        <form action="/logout" method="POST" style="display: inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="main">
    <div class="content">
        <h2>Buku yang Sudah Dikembalikan</h2>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $pengembalians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengembalian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($pengembalian->buku->judul ?? 'Buku tidak ditemukan'); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($pengembalian->tanggal_pinjam)->format('d-m-Y')); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d-m-Y')); ?></td>
                    <td>
                        <span class="badge badge-dikembalikan">Dikembalikan</span>
                    </td>
                    <td>
                        <a href="<?php echo e(route('user.cetak_bukti', $pengembalian->id)); ?>" target="_blank" class="btn-cetak">Cetak Bukti Kembali</a>
                        <a href="/user/ulasan?tambah=1&buku_id=<?php echo e($pengembalian->buku_id); ?>" class="btn-ulasan">Beri Ulasan</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="empty">Belum ada buku yang dikembalikan</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/user/pengembalian.blade.php ENDPATH**/ ?>