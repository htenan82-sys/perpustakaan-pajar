<?php
session_start();
include '../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID anggota tidak valid!'); window.location='index.php';</script>";
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Cek apakah data anggota ada
$check = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'");
if (mysqli_num_rows($check) == 0) {
    echo "<script>alert('Data anggota tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Cek apakah anggota masih memiliki peminjaman aktif
$check_peminjaman = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_anggota='$id' AND status='dipinjam'");
if (mysqli_num_rows($check_peminjaman) > 0) {
    echo "<script>alert('Tidak dapat menghapus anggota yang masih memiliki peminjaman aktif!'); window.location='index.php';</script>";
    exit;
}

// Hapus data anggota
$query = "DELETE FROM anggota WHERE id_anggota='$id'";
if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data anggota berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data anggota: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
}
?>