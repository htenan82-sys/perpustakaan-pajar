<?php
session_start();
include 'koneksi.php';

// Simulate user login
$username = 'user';
$password = 'user123';

// Get user data
$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

// Check password
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['login'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    echo "Login successful as: " . $user['username'] . " with role: " . $user['role'] . "\n";

    // Test user dashboard access
    if ($user['role'] == 'user') {
        // Get user data
        $user_id = $_SESSION['user_id'] ?? null;
        if (!$user_id) {
            // Cari anggota berdasarkan username
            $anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='$username'");
            if (mysqli_num_rows($anggota_query) > 0) {
                $anggota = mysqli_fetch_assoc($anggota_query);
                $_SESSION['user_id'] = $anggota['id_anggota'];
                $user_id = $anggota['id_anggota'];
                echo "Found anggota with ID: $user_id\n";
            } else {
                echo "No anggota found for username: $username\n";
            }
        }

        // Get statistics
        $total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
        $total_peminjaman = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_anggota='$user_id'"))['total'];
        $peminjaman_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_anggota='$user_id' AND status='dipinjam'"))['total'];

        echo "User statistics:\n";
        echo "- Total books: $total_buku\n";
        echo "- Total loans: $total_peminjaman\n";
        echo "- Active loans: $peminjaman_aktif\n";
    }
} else {
    echo "Login failed\n";
}
?>