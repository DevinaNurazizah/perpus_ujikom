<!DOCTYPE html>
<html>
<head>
    <title>Tambah Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #5b3cc4;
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
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #5b3cc4;
            box-shadow: 0 0 0 2px rgba(91, 60, 196, 0.15);
        }

        .btn-simpan {
            background-color: #5b3cc4;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-simpan:hover {
            background-color: #472ea3;
        }

        .btn-back {
            display: inline-block;
            margin-right: 10px;
            padding: 12px 24px;
            background-color: #666;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-back:hover {
            background-color: #444;
        }

        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Tambah Admin</h1>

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

        <input type="hidden" name="role" value="admin">

        <div style="margin-top: 20px;">
            <a href="/data_admin" class="btn-back">Kembali</a>
            <button type="submit" class="btn-simpan">Simpan</button>
        </div>
    </form>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/tambah_admin.blade.php ENDPATH**/ ?>