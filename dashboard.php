<?php
include 'koneksi.php';
cek_login();

$total  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM peminjaman"))['n'];
$unit   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah),0) AS n FROM peminjaman"))['n'];
$kalib  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM peminjaman WHERE kondisi='Perlu Kalibrasi'"))['n'];
$terbaru = mysqli_query($koneksi, "SELECT * FROM peminjaman ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - <?= NAMA_LAB ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <img src="assets/logo.svg" alt="Logo Laboratorium" width="40" height="40">
    <h1><?= NAMA_LAB ?></h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Data</a>
        <a href="tambah.php">Tambah</a>
        <a href="logout.php">Logout (<?= h($_SESSION['user']) ?>)</a>
    </nav>
</header>

<main>
    <section>
        <h2>Selamat datang, <?= h($_SESSION['user']) ?></h2>
        <p>Lihat <a href="#tata-tertib">tata tertib</a> atau kunjungi
           <a href="https://www.unila.ac.id" target="_blank">Universitas Lampung</a>.</p>

        <div class="stat">
            <article class="card"><span class="badge">Total</span><h3><?= $total ?></h3><p>Data peminjaman</p></article>
            <article class="card"><span class="badge">Unit</span><h3><?= $unit ?></h3><p>Unit dipinjam</p></article>
            <article class="card"><span class="badge">Cek</span><h3><?= $kalib ?></h3><p>Perlu kalibrasi</p></article>
        </div>
    </section>

    <section id="tata-tertib">
        <div class="info-box">
            <h3>Tata Tertib Peminjaman</h3>
            <ol>
                <li>Peminjam wajib menunjukkan kartu mahasiswa.</li>
                <li>Periksa kondisi alat sebelum dibawa.</li>
                <li>Alat dikembalikan sesuai jadwal.</li>
                <li>Kerusakan menjadi tanggung jawab peminjam.</li>
            </ol>
        </div>

        <aside class="info-box">
            <h3>Kategori Alat</h3>
            <ul>
                <?php foreach ($daftar_kategori as $k) { ?><li><?= h($k) ?></li><?php } ?>
            </ul>
        </aside>
    </section>

    <section class="bersih">
        <h2>Jadwal Piket Asisten</h2>
        <table>
            <tr>
                <th rowspan="2">Hari</th>
                <th colspan="2">Jam Operasional</th>
                <th rowspan="2">Penanggung Jawab</th>
            </tr>
            <tr>
                <th>Sesi Pagi</th>
                <th>Sesi Siang</th>
            </tr>
            <tr>
                <td>Senin - Rabu</td>
                <td>08:00 - 11:30 WIB</td>
                <td>13:00 - 16:00 WIB</td>
                <td>Asisten Divisi Jaringan</td>
            </tr>
            <tr>
                <td>Kamis - Jumat</td>
                <td>08:00 - 11:00 WIB</td>
                <td>13:30 - 16:00 WIB</td>
                <td>Asisten Divisi Pemrograman</td>
            </tr>
            <tr>
                <td colspan="4">Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab</td>
            </tr>
        </table>
    </section>

    <section>
        <h2>5 Peminjaman Terbaru</h2>
        <table>
            <tr><th>No</th><th>Kode</th><th>Nama Alat</th><th>Jumlah</th></tr>
            <?php while ($r = mysqli_fetch_assoc($terbaru)) { ?>
            <tr>
                <td><?= nomor_global() ?></td>
                <td><?= h($r['kode_alat']) ?></td>
                <td><?= h($r['nama_alat']) ?></td>
                <td><?= $r['jumlah'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </section>
</main>

<footer><p>&copy; 2026 <?= NAMA_LAB ?> - <?= JURUSAN ?></p></footer>
</body>
</html>
