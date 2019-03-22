<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit;
}

// Validasi dan sanitasi input
$id = (int)$_POST['id'];
$user_id = $_SESSION['user_id'];
$tanggal = trim($_POST['tanggal']);
$jenis = trim($_POST['jenis']);
$deskripsi = trim($_POST['deskripsi']);
$jumlah = (float)$_POST['jumlah'];

// Validasi input
if (empty($tanggal) || empty($jenis) || empty($deskripsi) || $jumlah <= 0) {
    echo "<script>alert('Semua field harus diisi dengan benar!'); window.history.back();</script>";
    exit;
}

if (!in_array($jenis, ['pemasukan', 'pengeluaran'])) {
    echo "<script>alert('Jenis transaksi tidak valid!'); window.history.back();</script>";
    exit;
}

// Pastikan hanya user yang memiliki data tersebut yang bisa mengupdate
$check_stmt = $conn->prepare("SELECT id FROM transaksi WHERE id = ? AND user_id = ?");
$check_stmt->bind_param("ii", $id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    echo "<script>alert('Unauthorized access!'); window.location.href='../pages/dashboard.php';</script>";
    exit;
}

// Update data
$query = $conn->prepare("UPDATE transaksi SET tanggal=?, jenis=?, deskripsi=?, jumlah=? WHERE id=? AND user_id=?");
$query->bind_param("sssdii", $tanggal, $jenis, $deskripsi, $jumlah, $id, $user_id);

if ($query->execute()) {
    header("Location: ../pages/dashboard.php?success=updated");
} else {
    echo "<script>alert('Gagal mengupdate data!'); window.history.back();</script>";
}
?>
