<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fdfaf6;
            margin: 0;
            padding: 40px;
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

        h1 {
            color: #3e2723;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #6d4c41;
            font-weight: 500;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #8d6e63;
        }

        .btn-simpan {
            background-color: #8d6e63;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            background-color: #5d4037;
        }

        .btn-kembali {
            color: #8d6e63;
            text-decoration: none;
            margin-right: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-kembali:hover {
            color: #5d4037;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Edit Peminjaman</h1>

    <form action="<?php echo e(route('data_peminjaman.update', $peminjaman->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="form-group">
            <label for="user_id">Pilih User</label>
            <select name="user_id" id="user_id" required>
                <option value="">-- Pilih User --</option>
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php echo e($peminjaman->user_id == $user->id ? 'selected' : ''); ?>>
                        <?php echo e($user->name); ?> (<?php echo e($user->email); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="buku_id">Pilih Buku</label>
            <select name="buku_id" id="buku_id" required>
                <option value="">-- Pilih Buku --</option>
                <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($book->id); ?>" <?php echo e($peminjaman->buku_id == $book->id ? 'selected' : ''); ?>>
                        <?php echo e($book->judul); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="<?php echo e($peminjaman->tanggal_pinjam); ?>" required>
        </div>

        <div class="form-group">
            <label for="tanggal_kembali">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="<?php echo e($peminjaman->tanggal_kembali); ?>">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" required>
                <option value="dipinjam" <?php echo e($peminjaman->status == 'dipinjam' ? 'selected' : ''); ?>>Dipinjam</option>
                <option value="dikembalikan" <?php echo e($peminjaman->status == 'dikembalikan' ? 'selected' : ''); ?>>Dikembalikan</option>
            </select>
        </div>

        <button type="submit" class="btn-simpan">Update</button>
        <a href="/data_peminjaman" class="btn-kembali">Kembali</a>
    </form>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/edit_peminjaman.blade.php ENDPATH**/ ?>