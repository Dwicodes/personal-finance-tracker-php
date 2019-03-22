<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: ../pages/login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Pastikan hanya data milik user tersebut yang bisa dihapus
$query = $conn->prepare("DELETE FROM transaksi WHERE id = ? AND user_id = ?");
$query->bind_param("ii", $id, $user_id);
$query->execute();

header("Location: ../pages/dashboard.php");
?>
