<?php
include 'koneksi.php';

mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");
mysqli_query($conn, "DROP TABLE IF EXISTS `buku`");

$sql = "CREATE TABLE IF NOT EXISTS `buku` (
    `id_buku` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(255) NOT NULL,
    `pengarang` VARCHAR(255),
    `penerbit` VARCHAR(255),
    `tahun_terbit` INT,
    `isbn` VARCHAR(20),
    `kategori` VARCHAR(100),
    `stok` INT DEFAULT 0,
    `lokasi` VARCHAR(100)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

echo "Attempting to create buku table...<br>";
echo "SQL: " . htmlspecialchars($sql) . "<br><br>";

if (mysqli_query($conn, $sql)) {
    echo "✓ SUCCESS! Table buku created<br>";
} else {
    echo "✗ FAILED!<br>";
    echo "Error Code: " . mysqli_errno($conn) . "<br>";
    echo "Error Message: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
