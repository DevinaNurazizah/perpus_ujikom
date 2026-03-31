<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku - User</title>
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

        .content h2 {
            color: #3e2723;
            margin-bottom: 20px;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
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
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(93, 64, 55, 0.1);
        }

        .book-card .img-container {
            width: 100%;
            height: 280px;
            border-radius: 8px;
            overflow: hidden;
            background: #fdfaf6;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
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

        .book-info {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .book-card h4 {
            font-size: 16px;
            color: #3e2723;
            margin-bottom: 5px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 45px;
        }

        .book-card .penulis {
            font-size: 13px;
            color: #8d6e63;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .book-meta {
            font-size: 11px;
            color: #a1887f;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 15px;
            text-align: center;
        }

        .badge-tersedia {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .badge-kosong {
            background: #ffebee;
            color: #c62828;
        }

        .btn-pinjam {
            display: block;
            width: 100%;
            background: #8d6e63;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.3s;
        }

        .btn-pinjam:hover {
            background: #5d4037;
        }

        .btn-pinjam:disabled {
            background: #d7ccc8;
            cursor: not-allowed;
            color: #a1887f;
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
        <form action="/logout" method="POST" style="display: inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="main">
    <div class="content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="margin-bottom: 0;">Jelajahi Koleksi Kami</h2>
            <div style="font-size: 14px; color: #6d4c41;">Menampilkan <?php echo e($categories->sum(fn($c) => $c->books->count())); ?> buku</div>
        </div>
        
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($category->books->count() > 0): ?>
            <div class="category-section" style="margin-bottom: 50px;">
                <h3 style="color: #5d4037; border-bottom: 2px solid #c2a371; display: inline-block; padding-bottom: 5px; margin-bottom: 20px;">
                    Jenis Buku: <?php echo e($category->nama); ?>

                </h3>
                <div class="book-grid">
                    <?php $__currentLoopData = $category->books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="book-card">
                        <a href="<?php echo e(route('user.buku.detail', $buku->id)); ?>" style="text-decoration: none; color: inherit; display: block;">
                            <div class="img-container">
                                <?php if($buku->gambar): ?>
                                    <img src="<?php echo e(asset('books/' . rawurlencode($buku->gambar))); ?>" alt="<?php echo e($buku->judul); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/200x280?text=No+Cover" alt="No Cover">
                                <?php endif; ?>
                            </div>
                            <div class="book-info">
                                <h4><?php echo e($buku->judul); ?></h4>
                                <p class="penulis"><?php echo e($buku->penulis); ?></p>
                                <p style="font-size: 11px; color: #757575; margin-bottom: 10px; line-height: 1.5; height: 33px; overflow: hidden;">
                                    <?php echo e(Str::limit($buku->deskripsi, 60)); ?>

                                </p>
                                <div class="book-meta">
                                    <span><?php echo e($buku->tahun); ?></span>
                                    <span>Stok: <?php echo e($buku->stok); ?></span>
                                </div>
                            </div>
                        </a>
                        
                        <span class="badge <?php echo e($buku->stok > 0 ? 'badge-tersedia' : 'badge-kosong'); ?>">
                            <?php echo e($buku->stok > 0 ? 'Tersedia: ' . $buku->stok : 'Stok Habis'); ?>

                        </span>

                        <?php if($buku->stok > 0): ?>
                            <form class="form-pinjam" action="<?php echo e(route('user.pinjam')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="buku_id" value="<?php echo e($buku->id); ?>">
                                <input type="hidden" class="judul-buku" value="<?php echo e($buku->judul); ?>">
                                <button type="submit" class="btn-pinjam">Pinjam Sekarang</button>
                            </form>
                        <?php else: ?>
                            <button class="btn-pinjam" disabled>Tidak Tersedia</button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($categories->sum(fn($c) => $c->books->count()) == 0): ?>
        <div style="text-align: center; padding: 50px; background: #fff; border-radius: 15px; border: 1px solid #efebe9;">
            <p style="color: #8d6e63;">Belum ada buku yang tersedia di katalog saat ini.</p>
        </div>
        <?php endif; ?>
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
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/user/buku.blade.php ENDPATH**/ ?>