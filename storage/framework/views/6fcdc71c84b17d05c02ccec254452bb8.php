<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pengembalian Buku</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 20px;
            background-color: #fff;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            font-size: 14px;
        }

        .content {
            margin: 0 auto;
            width: 80%;
        }

        .content h2 {
            text-align: center;
            text-decoration: underline;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .info-table td {
            padding: 10px;
            vertical-align: top;
        }

        .info-table .label {
            width: 30%;
            font-weight: bold;
        }

        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }

        .footer .signature {
            text-align: center;
            width: 200px;
        }

        .footer .signature .space {
            height: 80px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }

        .btn-print {
            background-color: #8d6e63;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-print:hover {
            background-color: #5d4037;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <a href="/user/pengembalian" class="btn-print">Kembali</a>
        <button onclick="window.print()" class="btn-print">Cetak Sekarang</button>
    </div>

    <div class="header">
        <h1>DigiLibrary</h1>
        <p>Alamat: Jl. Pendidikan No. 123, Kota Anda | Telp: (021) 12345678</p>
        <p>Email: perpus@domain.com | Website: www.perpusdigital.com</p>
    </div>

    <div class="content">
        <h2>BUKTI PENGEMBALIAN BUKU</h2>
        <p style="text-align: right;">ID Peminjaman: #<?php echo e($pengembalian->id); ?></p>

        <table class="info-table">
            <tr>
                <td class="label">Nama Peminjam</td>
                <td>: <?php echo e($pengembalian->user->name); ?></td>
            </tr>
            <tr>
                <td class="label">Judul Buku</td>
                <td>: <?php echo e($pengembalian->buku->judul); ?></td>
            </tr>
            <tr>
                <td class="label">Penulis</td>
                <td>: <?php echo e($pengembalian->buku->penulis); ?></td>
            </tr>
            <tr>
                <td class="label">Tanggal Pinjam</td>
                <td>: <?php echo e(\Carbon\Carbon::parse($pengembalian->tanggal_pinjam)->format('d-m-Y')); ?></td>
            </tr>
            <tr>
                <td class="label">Tanggal Kembali</td>
                <td>: <?php echo e(\Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d-m-Y')); ?></td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>: <span style="color: green; font-weight: bold;">TELAH DIKEMBALIKAN</span></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Peminjam,</p>
            <div class="space"></div>
            <p>( <?php echo e($pengembalian->user->name); ?> )</p>
        </div>
        <div class="signature">
            <p>Petugas Perpustakaan,</p>
            <div class="space"></div>
            <p>( ................................ )</p>
        </div>
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/user/bukti_pengembalian.blade.php ENDPATH**/ ?>