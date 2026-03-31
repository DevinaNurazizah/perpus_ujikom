<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku - <?php echo e($book->judul); ?></title>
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

        .content {
            padding: 30px;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            color: #8d6e63;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: #5d4037;
        }

        .book-detail-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            display: flex;
            gap: 40px;
            border: 1px solid #efebe9;
        }

        .book-image {
            width: 300px;
            flex-shrink: 0;
        }

        .book-image img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .book-info {
            flex: 1;
        }

        .book-info h2 {
            font-size: 32px;
            color: #3e2723;
            margin-bottom: 10px;
        }

        .book-info .author {
            font-size: 18px;
            color: #6d4c41;
            margin-bottom: 20px;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
            background: #fdfaf6;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #efebe9;
        }

        .meta-item h4 {
            font-size: 14px;
            color: #6d4c41;
            margin-bottom: 5px;
        }

        .meta-item p {
            font-size: 16px;
            color: #3e2723;
            font-weight: 600;
        }

        .description {
            line-height: 1.8;
            color: #2b1d1d;
            margin-bottom: 30px;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .badge-tersedia {
            background: #efebe9;
            color: #5d4037;
        }

        .badge-kosong {
            background: #fbe9e7;
            color: #c62828;
        }

        .btn-pinjam {
            background: #8d6e63;
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-pinjam:hover {
            background: #5d4037;
        }

        .btn-pinjam:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .rating {
            color: #f1c40f;
        }

        .ulasan-container {
            margin-top: 40px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #efebe9;
        }

        .ulasan-item {
            border-bottom: 1px solid #efebe9;
            padding: 15px 0;
        }

        .ulasan-item:last-child {
            border-bottom: none;
        }

        .ulasan-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .ulasan-user {
            font-weight: 600;
            color: #3e2723;
        }

        .ulasan-date {
            font-size: 12px;
            color: #888;
        }

        @media (max-width: 900px) {
            .book-detail-container {
                flex-direction: column;
                align-items: center;
            }
            .book-image {
                width: 240px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <h2>DigiLibrary</h2>
    <div class="menu">
        <a href="/user/dashboard">Dashboard</a>
        <a href="/user/buku" class="active">Katalog Buku</a>
        <a href="/user/peminjaman">Peminjaman Saya</a>
        <a href="/user/pengembalian">Riwayat Pengembalian</a>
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
        <a href="<?php echo e(url()->previous()); ?>" class="btn-back">← Kembali</a>

        <div class="book-detail-container">
            <div class="book-image">
                <?php if($book->gambar): ?>
                    <img src="<?php echo e(asset('books/' . rawurlencode($book->gambar))); ?>" alt="<?php echo e($book->judul); ?>">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x420?text=No+Cover" alt="No Cover">
                <?php endif; ?>
            </div>

            <div class="book-info">
                <h2><?php echo e($book->judul); ?></h2>
                <p class="author">oleh <?php echo e($book->penulis); ?></p>

                <span class="badge <?php echo e($book->stok > 0 ? 'badge-tersedia' : 'badge-kosong'); ?>">
                    <?php echo e($book->stok > 0 ? 'Tersedia: ' . $book->stok . ' Buku' : 'Stok Habis'); ?>

                </span>

                <div class="meta-grid">
                    <div class="meta-item">
                        <h4>Jenis Buku</h4>
                        <p><?php echo e($book->kategori->nama ?? '-'); ?></p>
                    </div>
                    <div class="meta-item">
                        <h4>Penerbit</h4>
                        <p><?php echo e($book->penerbit); ?></p>
                    </div>
                    <div class="meta-item">
                        <h4>Tahun Terbit</h4>
                        <p><?php echo e($book->tahun); ?></p>
                    </div>
                </div>

                <div class="description">
                    <h4 style="margin-bottom: 10px; color: #333;">Deskripsi</h4>
                    <p><?php echo e($book->deskripsi ?: 'Tidak ada deskripsi untuk buku ini.'); ?></p>
                </div>

                <?php if($book->stok > 0): ?>
                    <form id="formPinjamUser" action="<?php echo e(route('user.pinjam')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="buku_id" value="<?php echo e($book->id); ?>">
                        
                        <div class="meta-grid" style="margin-bottom: 20px; grid-template-columns: repeat(2, 1fr);">
                            <div class="meta-item">
                                <label for="tanggal_pinjam" style="display: block; font-size: 14px; color: #6d4c41; margin-bottom: 5px; font-weight: 600;">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" required 
                                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #efebe9; background: #fff; font-size: 14px; color: #3e2723;"
                                    value="<?php echo e(date('Y-m-d')); ?>" min="<?php echo e(date('Y-m-d')); ?>">
                            </div>
                            <div class="meta-item">
                                <label for="tanggal_kembali" style="display: block; font-size: 14px; color: #6d4c41; margin-bottom: 5px; font-weight: 600;">Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" id="tanggal_kembali" required 
                                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #efebe9; background: #fff; font-size: 14px; color: #3e2723;"
                                    value="<?php echo e(date('Y-m-d', strtotime('+7 days'))); ?>" min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn-pinjam" style="width: 100%; text-align: center;">Ajukan Peminjaman</button>
                    </form>
                <?php else: ?>
                    <button class="btn-pinjam" disabled>Maaf, Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>

        <div class="ulasan-container">
            <h3 style="color: #3e2723; margin-bottom: 20px; border-bottom: 2px solid #efebe9; padding-bottom: 10px;">Ulasan Pembaca</h3>
            
            <?php $__empty_1 = true; $__currentLoopData = $ulasans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ulasan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="ulasan-item">
                    <div class="ulasan-header">
                        <span class="ulasan-user"><?php echo e($ulasan->user->name); ?></span>
                        <span class="ulasan-date"><?php echo e(\Carbon\Carbon::parse($ulasan->created_at)->format('d M Y')); ?></span>
                    </div>
                    <div class="rating" style="margin-bottom: 10px;">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $ulasan->rating): ?>
                                ★
                            <?php else: ?>
                                ☆
                            <?php endif; ?>
                        <?php endfor; ?>
                        <span style="color: #666; font-size: 13px; margin-left: 5px;">(<?php echo e($ulasan->rating); ?>/5)</span>
                    </div>
                    <p style="color: #444; line-height: 1.6;"><?php echo e($ulasan->ulasan); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p style="text-align: center; color: #888; padding: 20px;">Belum ada ulasan untuk buku ini.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.getElementById('formPinjamUser').addEventListener('submit', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Konfirmasi Peminjaman',
            text: "Apakah Anda yakin ingin meminjam buku '<?php echo e($book->judul); ?>'?",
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
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/user/detail_buku.blade.php ENDPATH**/ ?>