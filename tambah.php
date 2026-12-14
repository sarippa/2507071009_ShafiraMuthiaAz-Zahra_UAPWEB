<?php
include 'koneksi.php';
cek_login();

$opsi_lengkap = ['Kabel Power', 'Tas/Case', 'Manual Book'];

if (isset($_POST['simpan'])) {
    $kode    = $_POST['kode_alat'];
    $nama    = $_POST['nama_alat'];
    $kat     = $_POST['kategori'];
    $jumlah  = (int) $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lengkap = implode(", ", $_POST['perlengkapan'] ?? []);
    $tgl     = $_POST['tanggal_pinjam'];
    $jam     = $_POST['jam_pinjam'];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sssissss', $kode, $nama, $kat, $jumlah, $kondisi, $lengkap, $tgl, $jam);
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
    <title>Tambah Peminjaman - <?= NAMA_LAB ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1><?= NAMA_LAB ?></h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Data</a>
        <a href="tambah.php">Tambah</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main>
    <section class="card">
        <form method="POST">
            <fieldset>
                <legend>Tambah Peminjaman</legend>
                <input type="hidden" name="petugas" value="<?= h($_SESSION['user']) ?>">

                <label>Kode Alat</label>
                <input type="text" name="kode_alat" list="saran-kode" required>
                <datalist id="saran-kode">
                    <option value="LAB-PRJ-01">
                    <option value="LAB-RTR-02">
                    <option value="LAB-MLT-03">
                    <option value="LAB-LAN-04">
                </datalist>

                <label>Nama Alat</label>
                <input type="text" name="nama_alat" required>

                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($daftar_kategori as $k) { ?>
                    <option value="<?= h($k) ?>"><?= h($k) ?></option>
                    <?php } ?>
                </select>

                <label>Jumlah</label>
                <input type="number" name="jumlah" min="1" required>

                <label>Kondisi</label>
                <div>
                    <input type="radio" name="kondisi" value="Baik" required> Baik
                    <input type="radio" name="kondisi" value="Perlu Kalibrasi"> Perlu Kalibrasi
                </div>

                <label>Perlengkapan Tambahan</label>
                <div>
                    <?php foreach ($opsi_lengkap as $o) { ?>
                    <input type="checkbox" name="perlengkapan[]" value="<?= $o ?>"> <?= $o ?>
                    <?php } ?>
                </div>

                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" required>

                <label>Jam Pinjam</label>
                <input type="time" name="jam_pinjam" required>

                <button type="submit" name="simpan">Simpan</button>
            </fieldset>
        </form>
    </section>
</main>

<footer><p>&copy; 2026 <?= NAMA_LAB ?></p></footer>
</body>
</html>
