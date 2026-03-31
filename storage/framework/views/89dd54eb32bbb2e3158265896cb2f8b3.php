<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiLibrary - Digital Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        :root {
            --primary: #5d4037;
            --primary-dark: #3e2723;
            --secondary: #1a1110;
            --bg-light: #fdfaf6;
            --text-main: #2b1d1d;
            --text-muted: #6d4c41;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* NAVIGATION */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: #c2a371;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        /* MAIN PAGE WRAPPER */
        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HERO SECTION */
        .hero {
            position: relative;
            background: linear-gradient(135deg, #1a1110 0%, #5d4037 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 0 8%;
            color: white;
            overflow: hidden;
        }

        .hero-content {
            width: 50%;
            z-index: 10;
        }

        .hero-content h1 {
            font-size: 64px;
            line-height: 1.1;
            margin-bottom: 24px;
            font-weight: 800;
        }

        .hero-content h1 span {
            color: #c2a371;
        }

        .hero-content p {
            font-size: 18px;
            color: #d7ccc8;
            margin-bottom: 40px;
            line-height: 1.6;
            max-width: 500px;
        }

        .hero-image {
            position: absolute;
            right: -5%;
            top: 50%;
            transform: translateY(-50%);
            width: 50%;
            height: 80%;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: -20px 20px 60px rgba(0,0,0,0.5);
            z-index: 5;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* BUTTONS */
        .buttons {
            display: flex;
            gap: 20px;
        }

        .btn {
            padding: 16px 36px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #8d6e63;
            color: white;
            box-shadow: 0 10px 15px -3px rgba(141, 110, 99, 0.4);
        }

        .btn-primary:hover {
            background: #6d4c41;
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(141, 110, 99, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* FEATURES SECTION */
        .features {
            padding: 100px 8%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            background: white;
        }

        .feature-card {
            padding: 40px;
            border-radius: 20px;
            background: #fdfaf6;
            transition: all 0.3s ease;
            border: 1px solid #efebe9;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: white;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            border-color: #d7ccc8;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: #efebe9;
            color: #5d4037;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 24px;
        }

        .feature-card h3 {
            margin-bottom: 15px;
            font-size: 22px;
            color: var(--secondary);
        }

        .feature-card p {
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .hero-content h1 {
                font-size: 48px;
            }
            .hero-image {
                width: 45%;
                right: -10%;
            }
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                justify-content: center;
                padding-top: 100px;
                text-align: center;
            }
            .hero-content {
                width: 100%;
                margin-bottom: 50px;
            }
            .hero-content p {
                margin: 0 auto 40px;
            }
            .buttons {
                justify-content: center;
            }
            .hero-image {
                position: relative;
                width: 100%;
                right: 0;
                transform: none;
                height: 300px;
                margin-top: 20px;
            }
            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="page">
    <nav>
        <div class="logo">
            <i class="fas fa-book-reader"></i>
            DigiLibrary
        </div>
        <div class="nav-links">
            <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary" style="padding: 10px 25px;">Login</a>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-content">
            <h1>Baca Buku Lebih <span>Mudah</span> & Seru</h1>
            <p>
                Temukan ribuan koleksi buku digital berkualitas dalam genggaman Anda. Pinjam, baca, dan beri ulasan kapan saja dan di mana saja.
            </p>

            <div class="buttons">
                <a href="<?php echo e(url('/register')); ?>" class="btn btn-primary">
                    Mulai Sekarang <i class="fas fa-arrow-right"></i>
                </a>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary">
                    Jelajahi Buku
                </a>
            </div>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2070&auto=format&fit=crop" alt="Digital Library">
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3>Pencarian Mudah</h3>
            <p>Cari buku favorit Anda berdasarkan judul, penulis, atau kategori dengan sistem pencarian yang cepat.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-bolt"></i>
            </div>
            <h3>Akses Instan</h3>
            <p>Pinjam buku secara digital tanpa perlu menunggu antrean panjang. Langsung baca dari perangkat Anda.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-star"></i>
            </div>
            <h3>Rating & Ulasan</h3>
            <p>Berikan ulasan dan rating untuk buku yang telah Anda baca untuk membantu pembaca lainnya.</p>
        </div>
    </div>

    <footer style="padding: 50px 8%; background: #1a1110; color: #d7ccc8; text-align: center; border-top: 1px solid rgba(255,255,255,0.1);">
        <p>&copy; 2024 E-Pustaka Digital. All rights reserved.</p>
        <p style="margin-top: 10px; font-size: 14px;">Dibuat dengan <i class="fas fa-heart" style="color: #c2a371;"></i> untuk Literasi Indonesia</p>
    </footer>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/landing.blade.php ENDPATH**/ ?>