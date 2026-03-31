<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Comprehensive Library</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1110 0%, #5d4037 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            width: 420px;
            background: #fff;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .register-card h2 {
            color: #3e2723;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .register-card p {
            font-size: 14px;
            color: #6d4c41;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            color: #555;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #8d6e63;
            box-shadow: 0 0 0 3px rgba(141, 110, 99, 0.15);
        }

        .register-btn {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: linear-gradient(135deg, #8d6e63, #5d4037);
            border: none;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(141, 110, 99, 0.35);
            transition: 0.3s;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(141, 110, 99, 0.45);
        }

        .extra {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
        }

        .extra a {
            color: #8d6e63;
            text-decoration: none;
            font-weight: 600;
        }

        .extra a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Create Account</h2>
    <p>Register to access the library</p>

    <form method="POST" action="<?php echo e(url('/register')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" placeholder="Your name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Your email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Repeat password" required>
        </div>

        <button type="submit" class="register-btn">Register</button>
    </form>

    <div class="extra">
        Already have an account? <a href="<?php echo e(url('/login')); ?>">Login</a>
    </div>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/register.blade.php ENDPATH**/ ?>