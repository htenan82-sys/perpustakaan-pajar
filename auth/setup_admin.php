<?php
include __DIR__ . '/../koneksi.php';

$username = "admin";
$password = "admin123";
$role = "admin";

// Hash password dengan bcrypt
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah admin sudah ada
$check = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user_exists = mysqli_num_rows($check) > 0;

if ($user_exists) {
    // Update password jika user sudah ada
    $query = "UPDATE user SET password='$hashed_password', role='$role' WHERE username='$username'";
    if (mysqli_query($conn, $query)) {
        echo "✓ User admin berhasil diupdate!<br>";
        echo "Username: <strong>admin</strong><br>";
        echo "Password: <strong>admin123</strong>";
    } else {
        echo "✗ Error updating user: " . mysqli_error($conn);
    }
} else {
    // Insert user baru jika belum ada
    $query = "INSERT INTO user (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
    if (mysqli_query($conn, $query)) {
        echo "✓ User admin berhasil dibuat!<br>";
        echo "Username: <strong>admin</strong><br>";
        echo "Password: <strong>admin123</strong>";
    } else {
        echo "✗ Error creating user: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
