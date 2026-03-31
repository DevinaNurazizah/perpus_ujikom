<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | The Library</title>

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

.login-card {
    width: 380px;
    background: #fff;
    border-radius: 18px;
    padding: 40px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.2);
}

.login-card h2 {
    color: #3e2723;
    font-size: 26px;
    margin-bottom: 6px;
}

.login-card p {
    font-size: 14px;
    color: #6d4c41;
    margin-bottom: 22px;
}

/* FORM */
form {
    margin-top: 10px;
}

form input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 14px;
    margin-bottom: 14px;
    transition: 0.2s;
}

form input:focus {
    outline: none;
    border-color: #8d6e63;
    box-shadow: 0 0 0 3px rgba(141, 110, 99, 0.15);
}

form input::placeholder {
    color: #aaa;
}

/* BUTTON */
form button {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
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

form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(141, 110, 99, 0.45);
}

.extra {
    margin-top: 18px;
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

.error {
    background: #ffe5e5;
    color: #b10000;
    padding: 10px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 15px;
}

    </style>
</head>
<body>

<div class="login-card">
    <h2>Welcome Back</h2>
    <p>Login to access the library</p>

    
    <?php if($errors->any()): ?>
        <div class="error">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

   <form method="POST" action="/login">
    <?php echo csrf_field(); ?>

    <input type="email" name="email" placeholder="Email" required>
    <br>

    <input type="password" name="password" placeholder="Password" required>
    <br>

    <button type="submit">Login</button>
</form>


    <div class="extra">
        Don’t have an account?
        <a href="<?php echo e(url('/register')); ?>">Register</a>
    </div>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\perpus_ujikom\resources\views/login.blade.php ENDPATH**/ ?>