<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fix SQL Injection - menggunakan prepared statement
$stmt = $conn->prepare("SELECT jenis, SUM(jumlah) as total FROM transaksi WHERE user_id = ? GROUP BY jenis");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$pemasukan = 0;
$pengeluaran = 0;

while ($row = $result->fetch_assoc()) {
    if ($row['jenis'] == 'pemasukan') {
        $pemasukan = $row['total'];
    } elseif ($row['jenis'] == 'pengeluaran') {
        $pengeluaran = $row['total'];
    }
}

$saldo = $pemasukan - $pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Personal Finance Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Laporan Keuangan</h2>
        <div class="laporan-summary">
            <p><strong>Total Pemasukan:</strong> Rp <?= number_format($pemasukan, 0, ',', '.') ?></p>
            <p><strong>Total Pengeluaran:</strong> Rp <?= number_format($pengeluaran, 0, ',', '.') ?></p>
            <p class="saldo <?= $saldo >= 0 ? 'positif' : 'negatif' ?>">
                <strong>Saldo Akhir: Rp <?= number_format($saldo, 0, ',', '.') ?></strong>
            </p>
        </div>
        <p><a href="dashboard.php">Kembali ke Dashboard</a></p>
    </div>
</body>
</html>
