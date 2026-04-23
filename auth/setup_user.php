<?php
include __DIR__ . '/../koneksi.php';

$username = "user";
$password = "user123";
$role = "user";

// Hash password dengan bcrypt
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah user sudah ada
$check = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user_exists = mysqli_num_rows($check) > 0;

if ($user_exists) {
    // Update password jika user sudah ada
    $query = "UPDATE user SET password='$hashed_password', role='$role' WHERE username='$username'";
    if (mysqli_query($conn, $query)) {
        echo "✓ User biasa berhasil diupdate!<br>";
        echo "Username: <strong>user</strong><br>";
        echo "Password: <strong>user123</strong><br>";
        echo "Role: <strong>user</strong>";
    } else {
        echo "✗ Error updating user: " . mysqli_error($conn);
    }
} else {
    // Insert user baru jika belum ada
    $query = "INSERT INTO user (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
    if (mysqli_query($conn, $query)) {
        echo "✓ User biasa berhasil dibuat!<br>";
        echo "Username: <strong>user</strong><br>";
        echo "Password: <strong>user123</strong><br>";
        echo "Role: <strong>user</strong>";
    } else {
        echo "✗ Error creating user: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
