<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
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
            width: 90%;
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #6d4c41;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #8d6e63;
        }

        .btn-simpan {
            background-color: #8d6e63;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-simpan:hover {
            background-color: #5d4037;
        }

        .btn-back {
            display: inline-block;
            margin-right: 10px;
            padding: 12px 24px;
            background-color: #efebe9;
            color: #5d4037;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #d7ccc8;
        }

        .error-box {
            background-color: #fbe9e7;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 5px solid #c62828;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah User</h1>

    <?php if($errors->any()): ?>
        <div class="error-box">
            <ul style="margin: 0; padding-left: 20px;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/tambah_admin/store" method="POST">
        <?php echo csrf_field(); ?>

        <label>Nama</label>
        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="hidden" name="role" value="user">

        <div style="margin-top: 20px;">
            <a href="/data_user" class="btn-back">Kembali</a>
            <button type="submit" class="btn-simpan">Simpan</button>
        </div>
    </form>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/tambah_user.blade.php ENDPATH**/ ?>