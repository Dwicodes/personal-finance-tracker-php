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
    <title>Register - Personal Finance Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php if (isset($_GET['error']) && $_GET['error'] == 'username_exists'): ?>
            <div class="error-message">
                Username sudah digunakan. Pilih username lain!
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] == 'registration_failed'): ?>
            <div class="error-message">
                Registrasi gagal. Silakan coba lagi!
            </div>
        <?php endif; ?>
        <form action="../process/register_process.php" method="POST">
            <label>Username:</label><br>
            <input type="text" name="username" maxlength="50" pattern="[a-zA-Z0-9_]+" title="Username hanya boleh berisi huruf, angka, dan underscore" required><br><br>
            <label>Password:</label><br>
            <input type="password" name="password" minlength="6" required><br><br>
            <label>Konfirmasi Password:</label><br>
            <input type="password" name="confirm_password" minlength="6" required><br><br>
            <button type="submit">Register</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
    <script>
        // Validasi konfirmasi password
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak sama!');
            }
        });
    </script>
</body>
</html>
