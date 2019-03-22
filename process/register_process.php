<?php
require_once '../config/database.php';

// Validasi dan sanitasi input
$username = trim($_POST['username']);
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validasi input
if (empty($username) || empty($password) || empty($confirm_password)) {
    header("Location: ../pages/register.php?error=empty_fields");
    exit;
}

if ($password !== $confirm_password) {
    header("Location: ../pages/register.php?error=password_mismatch");
    exit;
}

if (strlen($password) < 6) {
    header("Location: ../pages/register.php?error=password_too_short");
    exit;
}

if (strlen($username) > 50) {
    header("Location: ../pages/register.php?error=username_too_long");
    exit;
}

// Validasi format username (hanya huruf, angka, dan underscore)
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    header("Location: ../pages/register.php?error=invalid_username");
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah username sudah digunakan
$check = $conn->prepare("SELECT * FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    header("Location: ../pages/register.php?error=username_exists");
} else {
    $query = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $query->bind_param("ss", $username, $password_hash);
    if ($query->execute()) {
        header("Location: ../pages/login.php?registered=1");
    } else {
        header("Location: ../pages/register.php?error=registration_failed");
    }
}
?>
