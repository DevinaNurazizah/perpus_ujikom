<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #3e2723;
            margin: 0;
        }

        .container {
            width: 90%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #5d4037;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #efebe9;
        }

        tr:nth-child(even) {
            background-color: #fdfaf6;
        }

        tr:hover {
            background-color: #efebe9;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #6d4c41;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-admin {
            background-color: #c62828;
            color: white;
        }

        .badge-user {
            background-color: #8d6e63;
            color: white;
        }

        .badge-petugas {
            background-color: #c2a371;
            color: white;
        }

        .btn-tambah {
            background-color: #8d6e63;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-tambah:hover {
            background-color: #5d4037;
        }

        .btn-edit {
            background-color: #8d6e63;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
            margin-right: 5px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #5d4037;
        }

        .btn-hapus {
            background-color: #c62828;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            background-color: #b71c1c;
        }

    </style>
</head>
<body>

<div class="container">
    
    <div class="top-bar">
        <h1>Data User</h1>
       
    </div>

    <?php if(session('success')): ?>
        <div style="background-color: #efebe9; color: #5d4037; padding: 10px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #8d6e63;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div style="background-color: #fbe9e7; color: #c62828; padding: 10px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #c62828;">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($user->name); ?></td>
                <td><?php echo e($user->email); ?></td>
                <td>
                    <?php if($user->role == 'admin'): ?>
                        <span class="badge badge-admin">Admin</span>
                    <?php elseif($user->role == 'petugas'): ?>
                        <span class="badge badge-petugas">Petugas</span>
                    <?php else: ?>
                        <span class="badge badge-user">User</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($user->id != auth()->id()): ?>
                    <form action="/data_user/<?php echo e($user->id); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="empty">Belum ada data user</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/admin/data_user.blade.php ENDPATH**/ ?>