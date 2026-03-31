<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petugas Dashboard- DigiLibrary</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #fdfaf6;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #1a1110;
            color: #fff;
            padding: 30px 20px;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 40px;
            text-align: center;
            color: #c2a371;
        }

        .menu a {
            display: block;
            padding: 12px 16px;
            color: #d7ccc8;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: 0.3s;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #5d4037;
            color: #fff;
        }

        /* MAIN */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: #fff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .topbar h1 {
            font-size: 20px;
            color: #3e2723;
        }

        .topbar a {
            text-decoration: none;
            background: #8d6e63;
            color: #fff;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.3s;
        }

        .topbar a:hover {
            background: #5d4037;
        }

        /* CONTENT */
        .content {
            padding: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border: 1px solid #efebe9;
            text-decoration: none;
            display: block;
            transition: 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #c2a371;
        }

        .card h3 {
            font-size: 14px;
            color: #6d4c41;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 26px;
            font-weight: bold;
            color: #5d4037;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .badge-admin {
            background: #c2a371;
            color: white;
        }

        .btn-quick {
            text-decoration: none;
            background: #8d6e63;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-quick:hover {
            background: #5d4037;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>DigiLibrary</h2>

    <div class="menu">
        <a href="/petugas/dashboard" class="active">Dashboard</a>
        <a href="/data_buku">Data Buku</a>
        <a href="/data_peminjaman">Data Peminjaman</a>
        <a href="/data_pengembalian">Data Pengembalian</a>
        <a href="/data_ulasan">Data Ulasan</a>
        <a href="/laporan">Cetak Laporan</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <!-- TOPBAR -->
    <div class="topbar">
        <h1>Dashboard Petugas</h1>
        <div style="display: flex; align-items: center; gap: 15px;">
            <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h2>Welcome, Petugas</h2>
        <p style="margin-bottom: 20px; color: #666;">
            This is the petugas (officer) dashboard.
        </p>

        <div class="cards">
            <a href="/data_buku" class="card">
                <h3>Total Buku</h3>
                <p><?php echo e(\App\Models\Book::count()); ?></p>
            </a>

            <a href="/data_peminjaman" class="card">
                <h3>Buku Dipinjam</h3>
                <p><?php echo e(\App\Models\Peminjaman::where('status', 'dipinjam')->count()); ?></p>
            </a>

            <a href="/data_pengembalian" class="card">
                <h3>Buku Dikembalikan</h3>
                <p><?php echo e(\App\Models\Peminjaman::where('status', 'dikembalikan')->count()); ?></p>
            </a>

            <a href="/data_ulasan" class="card">
                <h3>Total Ulasan</h3>
                <p><?php echo e(\App\Models\Ulasan::count()); ?></p>
            </a>
        </div>

        <div style="margin-top: 30px;">
            <h3 style="color: #3e2723; margin-bottom: 15px;">Aksi Cepat</h3>
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="/data_peminjaman/create" class="btn-quick">+ Peminjaman Baru</a>
                <a href="/data_buku/create" class="btn-quick">+ Tambah Buku</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/petugas/dashboard.blade.php ENDPATH**/ ?>