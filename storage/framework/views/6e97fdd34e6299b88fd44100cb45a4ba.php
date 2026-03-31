<!DOCTYPE html>
<html>
<head>
    <title>Tambah Ulasan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #2e7d32;
        }

        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .btn-simpan {
            background-color: #2e7d32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-simpan:hover {
            background-color: #1b5e20;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 15px;
            color: #666;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="/data_ulasan" class="btn-back">&larr; Kembali</a>
    <h1>Tambah Ulasan</h1>
    
    <form action="<?php echo e(route('data_ulasan.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        
        <div class="form-group">
            <label>User</label>
            <select name="user_id" required>
                <option value="">-- Pilih User --</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Buku</label>
            <select name="buku_id" required>
                <option value="">-- Pilih Buku --</option>
                <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($buku->id); ?>"><?php echo e($buku->judul); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Ulasan</label>
            <textarea name="ulasan" required placeholder="Masukkan ulasan..."></textarea>
        </div>
        
        <div class="form-group">
            <label>Rating (1-5)</label>
            <select name="rating" required>
                <option value="">-- Pilih Rating --</option>
                <option value="1">1 - Buruk</option>
                <option value="2">2 - Kurang</option>
                <option value="3">3 - Cukup</option>
                <option value="4">4 - Baik</option>
                <option value="5">5 - Sangat Baik</option>
            </select>
        </div>
        
        <button type="submit" class="btn-simpan">Simpan</button>
    </form>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/tambah_ulasan.blade.php ENDPATH**/ ?>