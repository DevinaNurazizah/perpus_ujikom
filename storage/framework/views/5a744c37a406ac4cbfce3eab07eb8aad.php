<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ulasan Buku - User</title>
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

        tr:hover {
            background: #efebe9;
        }

        .rating {
            color: #f1c40f;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6d4c41;
        }

        .alert {
            background: #efebe9;
            color: #5d4037;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 5px solid #8d6e63;
        }

        /* Modal Form */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            border: 1px solid #efebe9;
        }

        .modal-content h3 {
            color: #3e2723;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #6d4c41;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }

        .btn-simpan {
            background: #8d6e63;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            background: #5d4037;
        }

        .btn-close {
            background: #eee;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            transition: 0.3s;
        }

        .btn-close:hover {
            background: #ddd;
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
        <a href="/user/pengembalian">Riwayat Pengembalian</a>
        <a href="/user/ulasan" class="active">Ulasan Buku</a>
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
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin-bottom: 0;">Ulasan Saya</h2>
            <button onclick="showModal()" style="background: #8d6e63; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s;">+ Beri Ulasan</button>
        </div>
        
        <?php if(session('success')): ?>
            <div class="alert"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Buku</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $ulasans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ulasan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($ulasan->buku->judul ?? 'Buku tidak ditemukan'); ?></td>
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
                    <td><?php echo e($ulasan->ulasan); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($ulasan->created_at)->format('d-m-Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="empty">Belum ada ulasan</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Form -->
    <div id="reviewModal" class="modal <?php echo e(request('tambah') ? 'show' : ''); ?>">
        <div class="modal-content">
            <h3>Beri Ulasan Buku</h3>
            <form action="/user/ulasan" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label>Pilih Buku</label>
                    <select name="buku_id" id="buku_id" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($book->id); ?>" <?php echo e(request('buku_id') == $book->id ? 'selected' : ''); ?>><?php echo e($book->judul); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Rating</label>
                    <select name="rating" required>
                        <option value="5">5 - Sangat Bagus</option>
                        <option value="4">4 - Bagus</option>
                        <option value="3">3 - Cukup</option>
                        <option value="2">2 - Kurang</option>
                        <option value="1">1 - Sangat Kurang</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ulasan</label>
                    <textarea name="ulasan" rows="4" placeholder="Tulis ulasan Anda di sini..." required></textarea>
                </div>
                <button type="submit" class="btn-simpan">Kirim Ulasan</button>
                <button type="button" class="btn-close" onclick="closeModal()">Batal</button>
            </form>
        </div>
    </div>

    <script>
        function showModal() {
            document.getElementById('reviewModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('reviewModal').classList.remove('show');
            // Bersihkan URL parameter jika ada
            if (window.location.search.indexOf('tambah=1') > -1) {
                window.location.href = '/user/ulasan';
            }
        }
    </script>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/user/ulasan.blade.php ENDPATH**/ ?>