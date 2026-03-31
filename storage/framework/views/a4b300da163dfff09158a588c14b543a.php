<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - DigiLibrary</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #3e2723;
            margin-bottom: 5px;
        }

        .welcome p {
            color: #6d4c41;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #efebe9;
            cursor: pointer;
            text-decoration: none;
            display: block;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #d7ccc8;
        }

        .card h3 {
            font-size: 14px;
            color: #6d4c41;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
            color: #5d4037;
        }

        .recent-section {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #efebe9;
        }

        .recent-section h3 {
            margin-bottom: 20px;
            color: #3e2723;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #efebe9;
            color: #6d4c41;
            font-size: 14px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #efebe9;
            font-size: 14px;
            color: #2b1d1d;
        }

        .btn-pinjam {
            background: #8d6e63;
            color: #fff;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 12px;
        }

        /* KATALOG BUKU */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .book-card {
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #efebe9;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            border-color: #c2a371;
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(93, 64, 55, 0.1);
        }

        .book-card .img-container {
            width: 100%;
            height: 220px;
            border-radius: 8px;
            overflow: hidden;
            background: #fdfaf6;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .book-card:hover img {
            transform: scale(1.05);
        }

        .book-card h4 {
            font-size: 14px;
            color: #3e2723;
            margin-bottom: 5px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 40px;
        }

        .book-card .penulis {
            font-size: 12px;
            color: #8d6e63;
            margin-bottom: 8px;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .badge-tersedia {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-kosong {
            background: #ffebee;
            color: #c62828;
        }

        .btn-card-pinjam {
            display: block;
            width: 100%;
            background: #8d6e63;
            color: #fff;
            padding: 8px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-card-pinjam:hover {
            background: #5d4037;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h2>DigiLibrary</h2>
    <div class="menu">
        <a href="/user/dashboard" class="active">Dashboard</a>
        <a href="/user/peminjaman">Peminjaman Saya</a>
        <a href="/user/pengembalian">Riwayat Pengembalian</a>
        <a href="/user/ulasan">Ulasan Buku</a>
    </div>
    <div class="user-actions">
        <form action="/logout" method="POST" style="display: inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="main">
    <div class="content">
        <div class="welcome">
            <h2>Selamat Datang, User!</h2>
            <p>Senang melihat Anda kembali! Berikut ringkasan aktivitas perpustakaan Anda.</p>
        </div>

        <div class="cards">
            <a href="/user/buku" class="card">
                <h3>Buku Tersedia</h3>
                <p><?php echo e($bukuTersedia); ?></p>
            </a>
            <a href="/user/peminjaman" class="card">
                <h3>Menunggu Konfirmasi</h3>
                <p><?php echo e($menungguKonfirmasi); ?></p>
            </a>
            <a href="/user/peminjaman" class="card">
                <h3>Sedang Dipinjam</h3>
                <p><?php echo e($sedangDipinjam); ?></p>
            </a>
            <a href="/user/pengembalian" class="card">
                <h3>Sudah Dikembalikan</h3>
                <p><?php echo e($sudahDikembalikan); ?></p>
            </a>
        </div>

        <?php if($peminjamanSaya->where('status', 'dipinjam')->count() > 0): ?>
        <div class="recent-section" style="margin-bottom: 30px;">
            <h3 style="margin-bottom: 20px;">Buku Sedang Anda Pinjam</h3>
            <div class="book-grid">
                <?php $__currentLoopData = $peminjamanSaya->where('status', 'dipinjam'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pinjam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="book-card">
                    <div class="img-container">
                        <?php if($pinjam->buku->gambar): ?>
                            <img src="<?php echo e(asset('books/' . rawurlencode($pinjam->buku->gambar))); ?>" alt="<?php echo e($pinjam->buku->judul); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/200x250?text=No+Cover" alt="No Cover">
                        <?php endif; ?>
                    </div>
                    <h4><?php echo e($pinjam->buku->judul); ?></h4>
                    <p class="penulis"><?php echo e($pinjam->buku->penulis); ?></p>
                    <div style="font-size: 11px; color: #8d6e63; margin-bottom: 10px;">
                        <strong>Jatuh Tempo:</strong> <?php echo e(\Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y')); ?>

                    </div>
                    <form action="<?php echo e(route('user.kembalikan', $pinjam->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-card-pinjam" onclick="return confirm('Yakin buku sudah dikembalikan?')">Kembalikan</button>
                    </form>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="recent-section" style="margin-top: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin-bottom: 0;">Katalog Buku Terbaru</h3>
                <a href="/user/buku" style="color: #8d6e63; text-decoration: none; font-size: 14px; font-weight: 600;">Lihat Semua &rarr;</a>
            </div>
            <div class="book-grid">
                <?php $__empty_1 = true; $__currentLoopData = $allBooks->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="book-card">
                    <a href="<?php echo e(route('user.buku.detail', $buku->id)); ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div class="img-container">
                            <?php if($buku->gambar): ?>
                                <img src="<?php echo e(asset('books/' . rawurlencode($buku->gambar))); ?>" alt="<?php echo e($buku->judul); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/200x250?text=No+Cover" alt="No Cover">
                            <?php endif; ?>
                        </div>
                        <h4><?php echo e($buku->judul); ?></h4>
                        <p class="penulis"><?php echo e($buku->penulis); ?></p>
                        <p style="font-size: 11px; color: #757575; margin-bottom: 8px; line-height: 1.4; height: 31px; overflow: hidden;">
                            <?php echo e(Str::limit($buku->deskripsi, 50)); ?>

                        </p>
                    </a>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <span class="badge <?php echo e($buku->stok > 0 ? 'badge-tersedia' : 'badge-kosong'); ?>" style="margin-bottom: 0;">
                            <?php echo e($buku->stok > 0 ? 'Tersedia' : 'Habis'); ?>

                        </span>
                        <span style="font-size: 11px; color: #8d6e63; font-weight: 600;">Stok: <?php echo e($buku->stok); ?></span>
                    </div>
                    <?php if($buku->stok > 0): ?>
                        <form class="form-pinjam" action="<?php echo e(route('user.pinjam')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="buku_id" value="<?php echo e($buku->id); ?>">
                            <input type="hidden" class="judul-buku" value="<?php echo e($buku->judul); ?>">
                            <button type="submit" class="btn-card-pinjam">Pinjam</button>
                        </form>
                    <?php else: ?>
                        <button class="btn-card-pinjam" style="background:#d7ccc8;color:#a1887f;cursor:not-allowed;" disabled>Habis</button>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p>Belum ada buku tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.form-pinjam').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const judul = this.querySelector('.judul-buku').value;
            
            Swal.fire({
                title: 'Konfirmasi Peminjaman',
                text: `Apakah Anda yakin ingin meminjam buku '${judul}'?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#8d6e63',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Pinjam!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/user/dashboard_new.blade.php ENDPATH**/ ?>