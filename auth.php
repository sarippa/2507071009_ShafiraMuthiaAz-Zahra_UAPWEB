<?php
include 'koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$pesan = '';

// REGISTRASI
if (isset($_POST['register'])) {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if ($nama == '' || $email == '' || $pass == '') {
        $pesan = 'Semua kolom wajib diisi.';
    } elseif (strlen($pass) < 6) {
        $pesan = 'Password minimal 6 karakter.';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $pesan = 'Registrasi berhasil, silakan login.';
        } else {
            $pesan = 'Nama sudah dipakai.';
        }
    }
}

// LOGIN
if (isset($_POST['login'])) {
    $nama = trim($_POST['nama']);
    $pass = $_POST['password'];

    if ($nama == '' || $pass == '') {
        $pesan = 'Nama dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id, nama, password FROM users WHERE nama = ?");
        mysqli_stmt_bind_param($stmt, 's', $nama);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['id']   = $user['id'];
            $_SESSION['user'] = $user['nama'];
            header('Location: dashboard.php');
            exit;
        }
        $pesan = 'Nama atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?= NAMA_LAB ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1><?= NAMA_LAB ?></h1>
</header>

<main>
    <?php if ($pesan != '') { ?><p class="pesan"><?= h($pesan) ?></p><?php } ?>

    <div class="grid-2">
        <section class="card">
            <form method="POST">
                <fieldset>
                    <legend>Login Asisten</legend>
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                    <label>Password</label>
                    <input type="password" name="password" required>
                    <button type="submit" name="login">Login</button>
                </fieldset>
            </form>
        </section>

        <section class="card">
            <form method="POST">
                <fieldset>
                    <legend>Registrasi</legend>
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                    <label>Email</label>
                    <input type="email" name="email" required>
                    <label>Password (min. 6 karakter)</label>
                    <input type="password" name="password" required>
                    <button type="submit" name="register">Daftar</button>
                </fieldset>
            </form>
        </section>
    </div>
</main>

<footer><p>&copy; 2026 <?= NAMA_LAB ?></p></footer>
</body>
</html>
