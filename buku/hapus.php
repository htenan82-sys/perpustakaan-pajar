<?php
include '../koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

header("Location: index.php");
?>
<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

header("Location: index.php");
?>