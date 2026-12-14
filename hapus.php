<?php
include 'koneksi.php';
cek_login();

$id = (int) ($_GET['id'] ?? 0);

// Sudah dikonfirmasi -> hapus
if (isset($_GET['ok'])) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM peminjaman WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hapus Data - <?= NAMA_LAB ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1><?= NAMA_LAB ?></h1></header>
<main>
    <section class="card">
        <h2>Konfirmasi Hapus</h2>
        <p>Yakin ingin menghapus data ini?</p>
        <a class="tombol" href="hapus.php?id=<?= $id ?>&ok=1">Ya, hapus</a>
        <a class="tombol" href="index.php">Batal</a>
    </section>
</main>
<footer><p>&copy; 2026 <?= NAMA_LAB ?></p></footer>
</body>
</html>
