<?php
include 'koneksi.php';
cek_login();

$id = (int) ($_GET['id'] ?? 0);
$opsi_lengkap = ['Kabel Power', 'Tas/Case', 'Manual Book'];

// Ambil data lama
$stmt = mysqli_prepare($koneksi, "SELECT * FROM peminjaman WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    header('Location: index.php');
    exit;
}

// Simpan perubahan
if (isset($_POST['update'])) {
    $kode    = $_POST['kode_alat'];
    $nama    = $_POST['nama_alat'];
    $kat     = $_POST['kategori'];
    $jumlah  = (int) $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lengkap = implode(", ", $_POST['perlengkapan'] ?? []);
    $tgl     = $_POST['tanggal_pinjam'];
    $jam     = $_POST['jam_pinjam'];

    $stmt = mysqli_prepare($koneksi,
        "UPDATE peminjaman SET kode_alat=?, nama_alat=?, kategori=?, jumlah=?, kondisi=?,
         perlengkapan=?, tanggal_pinjam=?, jam_pinjam=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'sssissssi', $kode, $nama, $kat, $jumlah, $kondisi, $lengkap, $tgl, $jam, $id);
    mysqli_stmt_execute($stmt);

    header('Location: index.php');
    exit;
}

$lengkap_lama = explode(", ", $data['perlengkapan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Peminjaman - <?= NAMA_LAB ?></title>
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
        <form method="POST" action="edit.php?id=<?= $id ?>">
            <fieldset>
                <legend>Edit Peminjaman</legend>
                <input type="hidden" name="petugas" value="<?= h($_SESSION['user']) ?>">

                <label>Kode Alat</label>
                <input type="text" name="kode_alat" list="saran-kode" value="<?= h($data['kode_alat']) ?>" required>
                <datalist id="saran-kode">
                    <option value="LAB-PRJ-01">
                    <option value="LAB-RTR-02">
                    <option value="LAB-MLT-03">
                    <option value="LAB-LAN-04">
                </datalist>

                <label>Nama Alat</label>
                <input type="text" name="nama_alat" value="<?= h($data['nama_alat']) ?>" required>

                <label>Kategori</label>
                <select name="kategori" required>
                    <?php foreach ($daftar_kategori as $k) { ?>
                    <option value="<?= h($k) ?>" <?= $data['kategori'] == $k ? 'selected' : '' ?>><?= h($k) ?></option>
                    <?php } ?>
                </select>

                <label>Jumlah</label>
                <input type="number" name="jumlah" min="1" value="<?= $data['jumlah'] ?>" required>

                <label>Kondisi</label>
                <div>
                    <input type="radio" name="kondisi" value="Baik" <?= $data['kondisi'] == 'Baik' ? 'checked' : '' ?> required> Baik
                    <input type="radio" name="kondisi" value="Perlu Kalibrasi" <?= $data['kondisi'] == 'Perlu Kalibrasi' ? 'checked' : '' ?>> Perlu Kalibrasi
                </div>

                <label>Perlengkapan Tambahan</label>
                <div>
                    <?php foreach ($opsi_lengkap as $o) { ?>
                    <input type="checkbox" name="perlengkapan[]" value="<?= $o ?>" <?= in_array($o, $lengkap_lama) ? 'checked' : '' ?>> <?= $o ?>
                    <?php } ?>
                </div>

                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="<?= $data['tanggal_pinjam'] ?>" required>

                <label>Jam Pinjam</label>
                <input type="time" name="jam_pinjam" value="<?= substr($data['jam_pinjam'], 0, 5) ?>" required>

                <button type="submit" name="update">Update</button>
            </fieldset>
        </form>
    </section>
</main>

<footer><p>&copy; 2026 <?= NAMA_LAB ?></p></footer>
</body>
</html>
