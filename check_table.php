<?php
include 'koneksi.php';

// Try to check if table exists
$sql = "SHOW TABLES LIKE 'buku'";
$result = mysqli_query($conn, $sql);
$exists = mysqli_num_rows($result) > 0;

echo "Table buku exists: " . ($exists ? "YES" : "NO") . "<br>";

if ($exists) {
    $sql = "SHOW CREATE TABLE buku";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_row($result);
    echo "Current buku table definition:<br>";
    echo "<pre>" . htmlspecialchars($row[1]) . "</pre>";
    
    // Try to drop it
    echo "<br>Attempting to drop buku table...<br>";
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");
    if (mysqli_query($conn, "DROP TABLE buku")) {
        echo "✓ Table dropped successfully<br>";
    } else {
        echo "✗ Error dropping table: " . mysqli_error($conn) . "<br>";
    }
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
} else {
    echo "Table does not exist, safe to create<br>";
}
?>
