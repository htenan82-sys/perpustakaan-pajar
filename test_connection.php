<?php
include 'koneksi.php';
echo "Database connection test:\n";
if ($conn) {
    echo "✓ Connection successful\n";
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku");
    if ($result) {
        $data = mysqli_fetch_assoc($result);
        echo "✓ Query successful, total books: " . $data['total'] . "\n";
    } else {
        echo "✗ Query failed: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "✗ Connection failed: " . mysqli_connect_error() . "\n";
}
?>