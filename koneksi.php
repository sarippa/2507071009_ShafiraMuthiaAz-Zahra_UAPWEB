<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

// Konstanta
define('NAMA_LAB', 'SIM-LAB Laboratorium Komputer');
const JURUSAN = 'Ilmu Komputer';

// Array daftar kategori
$daftar_kategori = ['Proyektor', 'Jaringan', 'Audio', 'Komputer', 'Alat Ukur'];

// Koneksi database
$koneksi = mysqli_connect('localhost', 'root', '', 'db_uap_simlab');
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}

// Fungsi 1: variable scope GLOBAL
$nomor = 0;
function nomor_global() {
    global $nomor;
    $nomor++;
    return $nomor;
}

// Fungsi 2: variable scope STATIC
function nomor_static() {
    static $n = 0;
    $n++;
    return $n;
}

// Proteksi halaman
function cek_login() {
    if (!isset($_SESSION['user'])) {
        header('Location: auth.php');
        exit;
    }
}

// Aman dari XSS
function h($teks) {
    return htmlspecialchars($teks ?? '');
}
