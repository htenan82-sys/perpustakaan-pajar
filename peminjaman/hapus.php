<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM peminjaman WHERE id='$id'");
mysqli_query($conn, "DELETE FROM detail_peminjaman WHERE peminjaman_id='$id'");

header("Location: index.php");
?>