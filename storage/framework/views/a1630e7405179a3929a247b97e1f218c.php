<!DOCTYPE html>
<html>
<head>
    <title>Bukti <?php echo e($peminjaman->status == 'dipinjam' ? 'Peminjaman' : 'Pengembalian'); ?> - <?php echo e($peminjaman->buku->judul); ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            border: 1px solid #eee;
            background-color: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .content div {
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        .label { font-weight: bold; min-width: 100px; }
        .value { text-align: right; }
        @media print {
            .no-print { display: none; }
            body { border: none; padding: 0; }
        }
        .btn-print {
            background: #333;
            color: #fff;
            padding: 8px 15px;
            text-decoration: none;
            font-size: 12px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" class="btn-print">Cetak Sekarang</button>
        <a href="<?php echo e(url()->previous()); ?>" class="btn-print" style="background: #888;">Kembali</a>
    </div>

    <div class="header">
        <h2 style="margin: 0;">DigiLibrary</h2>
        <p style="margin: 5px 0; font-size: 12px;">Bukti <?php echo e($peminjaman->status == 'dipinjam' ? 'Peminjaman' : 'Pengembalian'); ?> Buku</p>
        <p style="margin: 0; font-size: 10px;"><?php echo e(date('d-m-Y H:i')); ?></p>
    </div>

    <div class="content">
        <div><span class="label">ID Transaksi:</span> <span class="value">#<?php echo e($peminjaman->id); ?></span></div>
        <div><span class="label">Nama:</span> <span class="value"><?php echo e($peminjaman->user->name); ?></span></div>
        <div style="border-top: 1px dashed #eee; padding-top: 8px; margin-top: 8px;">
            <span class="label">Buku:</span> 
            <span class="value" style="font-weight: bold;"><?php echo e($peminjaman->buku->judul); ?></span>
        </div>
        <div><span class="label">Penulis:</span> <span class="value"><?php echo e($peminjaman->buku->penulis); ?></span></div>
        <div style="border-top: 1px dashed #eee; padding-top: 8px; margin-top: 8px;">
            <span class="label">Tgl Pinjam:</span> 
            <span class="value"><?php echo e(\Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y')); ?></span>
        </div>
        <div>
            <span class="label"><?php echo e($peminjaman->status == 'dipinjam' ? 'Jatuh Tempo:' : 'Tgl Kembali:'); ?></span> 
            <span class="value"><?php echo e(\Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y')); ?></span>
        </div>
        <div style="border-top: 1px dashed #eee; padding-top: 8px; margin-top: 8px;">
            <span class="label">Status:</span> 
            <span class="value" style="font-weight: bold; color: <?php echo e($peminjaman->status == 'dipinjam' ? 'blue' : 'green'); ?>;">
                <?php echo e(strtoupper($peminjaman->status)); ?>

            </span>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih telah menggunakan layanan perpustakaan kami.</p>
        <p>www.digilibrary.com</p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/cetak_peminjaman_single.blade.php ENDPATH**/ ?>