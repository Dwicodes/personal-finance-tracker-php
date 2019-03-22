<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit;
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Fix SQL Injection - menggunakan prepared statement
$stmt = $conn->prepare("SELECT * FROM transaksi WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Transaksi</h2>
        <form action="../process/edit_process.php" method="POST">
            <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
            <label>Tanggal:</label><br>
            <input type="date" name="tanggal" value="<?= htmlspecialchars($data['tanggal']) ?>" required><br><br>
            <label>Jenis:</label><br>
            <select name="jenis" required>
                <option value="pemasukan" <?= $data['jenis'] == 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
                <option value="pengeluaran" <?= $data['jenis'] == 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
            </select><br><br>
            <label>Deskripsi:</label><br>
            <input type="text" name="deskripsi" value="<?= htmlspecialchars($data['deskripsi']) ?>" required><br><br>
            <label>Jumlah:</label><br>
            <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']) ?>" step="0.01" min="0" required><br><br>
            <button type="submit">Update</button>
            <a href="dashboard.php" class="btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
