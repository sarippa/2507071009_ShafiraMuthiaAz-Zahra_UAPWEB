<?php
include 'koneksi.php';
cek_login();

// Pencarian (GET) + filter kategori (bonus)
$cari = $_GET['cari'] ?? '';
$kat  = $_GET['kategori'] ?? '';
$like = "%$cari%";
$katlike = ($kat == '') ? '%' : $kat;

$stmt = mysqli_prepare($koneksi,
    "SELECT * FROM peminjaman WHERE (nama_alat LIKE ? OR kode_alat LIKE ?) AND kategori LIKE ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $katlike);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Peminjaman - <?= NAMA_LAB ?></title>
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
        <form method="GET">
            <fieldset>
                <legend>Cari Data</legend>
                <input type="search" name="cari" placeholder="Kode / nama alat" value="<?= h($cari) ?>">
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($daftar_kategori as $k) { ?>
                    <option value="<?= h($k) ?>" <?= $kat == $k ? 'selected' : '' ?>><?= h($k) ?></option>
                    <?php } ?>
                </select>
                <button type="submit">Cari</button>
            </fieldset>
        </form>
    </section>

    <section>
        <h2>Data Peminjaman</h2>
        <table>
            <tr>
                <th>No</th><th>Kode</th><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th>
                <th>Kondisi</th><th>Perlengkapan</th><th>Tanggal</th><th>Jam</th><th>Aksi</th>
            </tr>
            <?php while ($r = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?= nomor_static() ?></td>
                <td><?= h($r['kode_alat']) ?></td>
                <td><?= h($r['nama_alat']) ?></td>
                <td><?= h($r['kategori']) ?></td>
                <td><?= $r['jumlah'] ?></td>
                <td><?= h($r['kondisi']) ?></td>
                <td><?= h($r['perlengkapan']) ?></td>
                <td><?= $r['tanggal_pinjam'] ?></td>
                <td><?= substr($r['jam_pinjam'], 0, 5) ?></td>
                <td>
                    <a href="edit.php?id=<?= $r['id'] ?>">Edit</a> |
                    <a href="hapus.php?id=<?= $r['id'] ?>">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </section>
</main>

<footer><p>&copy; 2026 <?= NAMA_LAB ?></p></footer>
</body>
</html>
