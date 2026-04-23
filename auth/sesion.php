<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<?php
session_start();

// Cek apakah sudah login, jika belum lempar ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-blue-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <i class="fas fa-book-reader"></i> APLIKASI PERPUSTAKAAN
            </h1>
            <div class="flex items-center gap-4">
                <span class="bg-blue-800 px-3 py-1 rounded-full text-sm">
                    <i class="fas fa-user-circle"></i> <?= $_SESSION['username']; ?> (<?= $_SESSION['role']; ?>)
                </span>
                <a href="auth/logout.php" class="hover:text-red-300 transition">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </div>
        </div>
    </nav>

    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <h2 class="text-3xl font-semibold text-gray-800">Selamat Datang di Panel Kendali</h2>
            <p class="text-gray-500 mt-2">Silakan pilih menu di bawah untuk mengelola data perpustakaan.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <a href="data_buku.php" class="group bg-white p-6 rounded-2xl shadow-md border-t-4 border-blue-500 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 text-blue-600 p-4 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <span class="text-gray-400 group-hover:text-blue-500 transition"><i class="fas fa-arrow-right"></i></span>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Data Buku</h3>
                <p class="text-gray-500 mt-1">Kelola koleksi buku, tambah, edit, atau hapus data.</p>
            </a>

            <a href="data_anggota.php" class="group bg-white p-6 rounded-2xl shadow-md border-t-4 border-green-500 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-green-100 text-green-600 p-4 rounded-xl group-hover:bg-green-600 group-hover:text-white transition">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <span class="text-gray-400 group-hover:text-green-500 transition"><i class="fas fa-arrow-right"></i></span>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Data Anggota</h3>
                <p class="text-gray-500 mt-1">Lihat dan atur daftar member/anggota perpustakaan.</p>
            </a>

            <a href="#" class="group bg-white p-6 rounded-2xl shadow-md border-t-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-purple-100 text-purple-600 p-4 rounded-xl group-hover:bg-purple-600 group-hover:text-white transition">
                        <i class="fas fa-file-invoice fa-2x"></i>
                    </div>
                    <span class="text-gray-400 group-hover:text-purple-500 transition"><i class="fas fa-arrow-right"></i></span>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Laporan</h3>
                <p class="text-gray-500 mt-1">Cetak laporan peminjaman dan pengembalian.</p>
            </a>

        </div>
    </main>

    <footer class="text-center py-10 text-gray-400 text-sm">
        &copy; 2024 Aplikasi Perpustakaan Digital. All rights reserved.
    </footer>

</body>
</html>