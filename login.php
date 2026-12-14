<?php
session_start();
include 'koneksi.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = $_GET['error'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama_lengkap, username, password, role FROM users WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['role']         = $user['role'];

            if ($user['role'] === 'owner') {
                header("Location: laporan.php");
            } elseif ($user['role'] === 'admin') {
                header("Location: menu.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kedai Kopi Senja</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f4f4f5; color: #18181b; display: flex; min-height: 100vh; align-items: center; justify-content: center; padding: 16px; }
        .login-box { width: 100%; max-width: 380px; background: #ffffff; border: 1px solid #d4d4d8; border-radius: 8px; padding: 28px; }
        .brand-top { text-align: center; margin-bottom: 20px; }
        .brand-top img { width: 54px; height: 54px; object-fit: contain; margin-bottom: 8px; }
        .brand-top h2 { margin: 0; font-size: 20px; }
        .brand-top p { margin: 4px 0 0; font-size: 13px; color: #52525b; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; }
        input { width: 100%; padding: 9px 11px; border: 1px solid #a1a1aa; border-radius: 5px; font-size: 14px; }
        button.btn-submit { width: 100%; padding: 10px; background: #18181b; color: #ffffff; border: none; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; }
        button.btn-submit:hover { background: #27272a; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 10px 12px; border-radius: 5px; font-size: 13px; margin-bottom: 14px; }
        .demo-toggle-wrap { margin-top: 14px; text-align: center; }
        .btn-toggle-demo { background: none; border: none; color: #52525b; font-size: 13px; text-decoration: underline; cursor: pointer; padding: 4px; }
        .btn-toggle-demo:hover { color: #18181b; }
        .demo-box { display: none; margin-top: 10px; padding: 12px; background: #fafafa; border: 1px solid #e4e4e7; border-radius: 6px; font-size: 12.5px; }
        .demo-title { font-weight: bold; margin: 0 0 8px; color: #18181b; }
        .demo-item { display: flex; justify-content: space-between; align-items: center; padding: 6px 8px; background: #ffffff; border: 1px solid #e4e4e7; border-radius: 5px; margin-bottom: 6px; cursor: pointer; }
        .demo-item:last-child { margin-bottom: 0; }
        .demo-item:hover { border-color: #18181b; background: #f4f4f5; }
        .demo-role { font-weight: bold; text-transform: capitalize; }
        .demo-cred { color: #52525b; font-family: monospace; font-size: 12px; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="brand-top">
        <img src="logo-kopi.png" alt="Logo Kopi Senja" onerror="this.style.display='none'">
        <h2>Kedai Kopi Senja</h2>
        <p>Masuk sesuai peran akun Anda</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <div class="demo-toggle-wrap">
        <button type="button" class="btn-toggle-demo" id="btnToggleDemo">Lihat Daftar Akun Uji Coba</button>
    </div>

    <div class="demo-box" id="demoBox">
        <p class="demo-title">Klik salah satu akun untuk mengisi otomatis:</p>
        <div class="demo-item" data-user="owner" data-pass="owner123">
            <span class="demo-role">Owner</span>
            <span class="demo-cred">owner / owner123</span>
        </div>
        <div class="demo-item" data-user="admin" data-pass="admin123">
            <span class="demo-role">Admin</span>
            <span class="demo-cred">admin / admin123</span>
        </div>
        <div class="demo-item" data-user="kasir" data-pass="kasir123">
            <span class="demo-role">Kasir</span>
            <span class="demo-cred">kasir / kasir123</span>
        </div>
    </div>
</div>

<script>
    const btnToggleDemo = document.getElementById('btnToggleDemo');
    const demoBox = document.getElementById('demoBox');
    const inputUser = document.getElementById('username');
    const inputPass = document.getElementById('password');

    btnToggleDemo.addEventListener('click', function () {
        const isHidden = demoBox.style.display === 'none' || demoBox.style.display === '';
        demoBox.style.display = isHidden ? 'block' : 'none';
        btnToggleDemo.textContent = isHidden ? 'Sembunyikan Daftar Akun' : 'Lihat Daftar Akun Uji Coba';
    });

    document.querySelectorAll('.demo-item').forEach(function (item) {
        item.addEventListener('click', function () {
            inputUser.value = this.getAttribute('data-user');
            inputPass.value = this.getAttribute('data-pass');
            inputPass.focus();
        });
    });
</script>
</body>
</html>