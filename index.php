<?php
session_start();

// Proteksi halaman: jika belum login, lempar kembali ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

// Cek role admin
if ($_SESSION['role'] != 'admin') {
    header("Location: user/index.php");
    exit;
}

include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <link rel="icon" href="assets/image/logo.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans text-slate-900">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <aside class="w-full md:w-64 bg-indigo-900 text-white p-6">
            <div class="mb-10 text-center">
                <h1 class="text-2xl font-bold tracking-wider">LIB-APP 📚</h1>
                <p class="text-indigo-300 text-xs mt-1 uppercase">Manajemen Perpustakaan</p>
            </div>
            
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 bg-indigo-700 p-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="buku/ui_buku/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-book w-5"></i> Data Buku
                </a>
                <a href="anggota/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-users w-5"></i> Data Anggota
                </a>
                <a href="peminjaman/ui_peminjaman/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-exchange-alt w-5"></i> Peminjaman
                </a>
                <div class="pt-10">
                    <a href="auth/logout.php" class="flex items-center gap-3 text-red-300 hover:text-red-100 p-3 transition">
                        <i class="fas fa-sign-out-alt w-5"></i> Keluar
                    </a>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Selamat Datang, <?= $_SESSION['username']; ?>!</h2>
                    <p class="text-slate-500">Berikut ringkasan aplikasi perpustakaan hari ini.</p>
                </div>
                <div class="hidden md:block">
                    <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-semibold">
                        Role: <?= $_SESSION['role']; ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php
                $buku_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
                $anggota_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota"))['total'];
                $peminjaman_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman"))['total'];
                ?>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="bg-blue-500 text-white p-4 rounded-xl shadow-lg shadow-blue-200">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Total Koleksi</p>
                        <h4 class="text-2xl font-bold"><?php echo $buku_count; ?> Buku</h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="bg-emerald-500 text-white p-4 rounded-xl shadow-lg shadow-emerald-200">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Terdaftar</p>
                        <h4 class="text-2xl font-bold"><?php echo $anggota_count; ?> Anggota</h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="bg-amber-500 text-white p-4 rounded-xl shadow-lg shadow-amber-200">
                        <i class="fas fa-hand-holding-heart fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Transaksi</p>
                        <h4 class="text-2xl font-bold"><?php echo $peminjaman_count; ?> Peminjaman</h4>
                    </div>
                </div>
            </div>

            <div class="mt-10 bg-indigo-600 rounded-3xl p-8 text-white flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-2/3">
                    <h3 class="text-2xl font-bold mb-2">Kelola Perpustakaan dengan Mudah</h3>
                    <p class="opacity-80 mb-4">Gunakan menu di samping kiri untuk mengelola data buku, anggota, dan transaksi peminjaman secara efisien.</p>
                </div>
                <div class="text-6xl opacity-20 hidden md:block">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
        </main>
    </div>

</body>
</html>