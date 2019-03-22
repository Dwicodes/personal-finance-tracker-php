<?php
session_start();
require_once '../config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Personal Finance Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                Login gagal. Username atau password salah!
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['registered'])): ?>
            <div class="success-message">
                Registrasi berhasil! Silakan login.
            </div>
        <?php endif; ?>
        <form action="../process/login_process.php" method="POST">
            <label>Username:</label><br>
            <input type="text" name="username" maxlength="50" required><br><br>
            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar</a></p>
    </div>
</body>
</html>
