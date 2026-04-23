<?php
include 'koneksi.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

mysqli_query($conn, "UPDATE user SET password='$password' WHERE username='admin'");

echo "Password berhasil diperbaiki!";