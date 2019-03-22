<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Transaksi</h2>
        <form action="../process/tambah_process.php" method="POST">
            <label>Tanggal:</label><br>
            <input type="date" name="tanggal" max="<?= date('Y-m-d') ?>" required><br><br>
            <label>Jenis:</label><br>
            <select name="jenis" required>
                <option value="">Pilih Jenis Transaksi</option>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select><br><br>
            <label>Deskripsi:</label><br>
            <input type="text" name="deskripsi" placeholder="Deskripsi transaksi" maxlength="255" required><br><br>
            <label>Jumlah:</label><br>
            <input type="number" name="jumlah" step="0.01" min="0.01" placeholder="Masukkan jumlah" required><br><br>
            <button type="submit">Simpan</button>
            <a href="dashboard.php" class="btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
