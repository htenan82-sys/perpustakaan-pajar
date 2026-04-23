<?php
session_start();
include '../../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

$id_peminjaman = $_GET['id'];

// Get peminjaman data
$data = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'");
$peminjaman = mysqli_fetch_assoc($data);

if (!$peminjaman) {
    header("Location: index.php");
    exit;
}

// Update peminjaman status and date
$tgl_kembali = date('Y-m-d');
$update = mysqli_query($conn, "
    UPDATE peminjaman 
    SET status = 'dikembalikan', tgl_kembali_aktual = '$tgl_kembali'
    WHERE id_peminjaman = '$id_peminjaman'
");

if ($update) {
    // Increase stok buku
    mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '{$peminjaman['id_buku']}'");
    
    // Redirect with success
    header("Location: index.php?success=return");
} else {
    header("Location: index.php?error=1");
}
?>
