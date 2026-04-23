<?php
include 'koneksi.php';

// Check MySQL version and settings
$result = mysqli_query($conn, "SELECT VERSION()");
$row = mysqli_fetch_row($result);
echo "MySQL Version: " . $row[0] . "<br>";

// Check innodb_strict_mode
$result = mysqli_query($conn, "SELECT @@innodb_strict_mode");
$row = mysqli_fetch_row($result);
echo "InnoDB Strict Mode: " . ($row[0] ? "ON" : "OFF") . "<br>";

// Try basic table creation
echo "<hr><h2>Testing Table Creation</h2>";

mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");
mysqli_query($conn, "DROP TABLE IF EXISTS test_buku");

// Try with MyISAM
$sql = "CREATE TABLE test_buku (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100)
) ENGINE=MyISAM";

echo "Attempting to create test_buku with MyISAM...<br>";
if (mysqli_query($conn, $sql)) {
    echo "✓ Success with MyISAM<br>";
    mysqli_query($conn, "DROP TABLE test_buku");
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

// Now try InnoDB with minimal columns
$sql = "CREATE TABLE test_buku2 (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100)
) ENGINE=InnoDB";

echo "<br>Attempting to create test_buku2 with InnoDB...<br>";
if (mysqli_query($conn, $sql)) {
    echo "✓ Success with InnoDB<br>";
    mysqli_query($conn, "DROP TABLE test_buku2");
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);
?>
