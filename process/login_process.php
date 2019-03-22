<?php
session_start();
require_once '../config/database.php';

// Validasi dan sanitasi input
$username = trim($_POST['username']);
$password = $_POST['password'];

// Validasi input kosong
if (empty($username) || empty($password)) {
    header("Location: ../pages/login.php?error=empty_fields");
    exit;
}

$query = $conn->prepare("SELECT * FROM users WHERE username = ?");
$query->bind_param("s", $username);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    // Regenerate session ID untuk keamanan
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header("Location: ../pages/dashboard.php");
} else {
    header("Location: ../pages/login.php?error=invalid_credentials");
}
?>
