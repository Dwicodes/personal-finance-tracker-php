<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit;
}

// Validasi dan sanitasi input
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

// Validasi tanggal tidak boleh di masa depan
if (strtotime($tanggal) > time()) {
    echo "<script>alert('Tanggal tidak boleh di masa depan!'); window.history.back();</script>";
    exit;
}

$query = $conn->prepare("INSERT INTO transaksi (user_id, tanggal, jenis, deskripsi, jumlah) VALUES (?, ?, ?, ?, ?)");
$query->bind_param("isssd", $user_id, $tanggal, $jenis, $deskripsi, $jumlah);

if ($query->execute()) {
    header("Location: ../pages/dashboard.php?success=added");
} else {
    echo "<script>alert('Gagal menambah data!'); window.history.back();</script>";
}
?>
