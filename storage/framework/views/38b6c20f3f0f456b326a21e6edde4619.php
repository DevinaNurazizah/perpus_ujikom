<!DOCTYPE html>
<html>
<head>
    <title>Edit Ulasan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #3e2723;
            margin-bottom: 20px;
        }

        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #6d4c41;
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
            background-color: #8d6e63;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            background-color: #5d4037;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 15px;
            color: #8d6e63;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: #5d4037;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="/data_ulasan" class="btn-back">&larr; Kembali</a>
    <h1>Edit Ulasan</h1>
    
    <form action="<?php echo e(route('data_ulasan.update', ['ulasan' => $data_ulasan->id])); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        
        <div class="form-group">
            <label>User</label>
            <select name="user_id" required>
                <option value="">-- Pilih User --</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php echo e($user->id == $data_ulasan->user_id ? 'selected' : ''); ?>>
                        <?php echo e($user->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Buku</label>
            <select name="buku_id" required>
                <option value="">-- Pilih Buku --</option>
                <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($buku->id); ?>" <?php echo e($buku->id == $data_ulasan->buku_id ? 'selected' : ''); ?>>
                        <?php echo e($buku->judul); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Ulasan</label>
            <textarea name="ulasan" required placeholder="Masukkan ulasan..."><?php echo e($data_ulasan->ulasan); ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Rating (1-5)</label>
            <select name="rating" required>
                <option value="1" <?php echo e($data_ulasan->rating == 1 ? 'selected' : ''); ?>>1 - Buruk</option>
                <option value="2" <?php echo e($data_ulasan->rating == 2 ? 'selected' : ''); ?>>2 - Kurang</option>
                <option value="3" <?php echo e($data_ulasan->rating == 3 ? 'selected' : ''); ?>>3 - Cukup</option>
                <option value="4" <?php echo e($data_ulasan->rating == 4 ? 'selected' : ''); ?>>4 - Baik</option>
                <option value="5" <?php echo e($data_ulasan->rating == 5 ? 'selected' : ''); ?>>5 - Sangat Baik</option>
            </select>
        </div>
        
        <button type="submit" class="btn-simpan">Update</button>
    </form>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/edit_ulasan.blade.php ENDPATH**/ ?>