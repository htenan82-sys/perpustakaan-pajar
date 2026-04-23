<?php
include 'koneksi.php';

echo "<h2>Checking Database Metadata</h2>";

// Check for views
echo "<h3>Views in perpustakaan database:</h3>";
$sql = "SELECT * FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_SCHEMA='perpustakaan'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- " . $row['TABLE_NAME'] . "<br>";
    }
} else {
    echo "No views found<br>";
}

// Check for table constraints
echo "<h3>Referential Constraints:</h3>";
$sql = "SELECT * FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA='perpustakaan'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- " . $row['CONSTRAINT_NAME'] . "<br>";
    }
} else {
    echo "No referential constraints found<br>";
}

// Check if buku exists
echo "<h3>Check if buku table exists:</h3>";
$sql = "SHOW TABLES LIKE 'buku'";
$result = mysqli_query($conn, $sql);
echo mysqli_num_rows($result) > 0 ? "YES - buku exists<br>" : "NO - buku doesn't exist<br>";

// Check all tables
echo "<h3>All tables in perpustakaan:</h3>";
$sql = "SHOW TABLES FROM perpustakaan";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_row($result)) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "No tables found<br>";
}

mysqli_close($conn);
?>
