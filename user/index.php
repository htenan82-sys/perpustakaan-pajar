<?php
session_start();
include '../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Cek role user
if ($_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit;
}

// Get user data
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    // Cari anggota berdasarkan username
    $username = $_SESSION['username'];
    $anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='$username'");
    if (mysqli_num_rows($anggota_query) > 0) {
        $anggota = mysqli_fetch_assoc($anggota_query);
        $_SESSION['user_id'] = $anggota['id_anggota'];
        $user_id = $anggota['id_anggota'];
    }
}

// Get statistics
$total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
$total_peminjaman = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_anggota='$user_id'"))['total'];
$peminjaman_aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE id_anggota='$user_id' AND status='dipinjam'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Perpustakaan</title>
    <link rel="icon" href="../assets/image/logo.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans text-slate-900">

    <div class="min-h-screen flex flex-col md:flex-row">

        <aside class="w-full md:w-64 bg-emerald-900 text-white p-6">
            <div class="mb-10 text-center">
                <h1 class="text-2xl font-bold tracking-wider">LIB-APP 📚</h1>
                <p class="text-emerald-300 text-xs mt-1 uppercase">User Dashboard</p>
            </div>

            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 bg-emerald-700 p-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="buku.php" class="flex items-center gap-3 hover:bg-emerald-800 p-3 rounded-lg transition">
                    <i class="fas fa-book w-5"></i> Cari Buku
                </a>
                <a href="peminjaman.php" class="flex items-center gap-3 hover:bg-emerald-800 p-3 rounded-lg transition">
                    <i class="fas fa-exchange-alt w-5"></i> Peminjaman Saya
                </a>
                <div class="pt-10">
                    <a href="../auth/logout.php" class="flex items-center gap-3 text-red-300 hover:text-red-100 p-3 transition">
                        <i class="fas fa-sign-out-alt w-5"></i> Keluar
                    </a>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Selamat Datang, <?= $_SESSION['username']; ?>!</h2>
                    <p class="text-slate-500">Dashboard perpustakaan untuk anggota</p>
                </div>
                <div class="hidden md:block">
                    <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-semibold">
                        Role: User
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="bg-blue-500 text-white p-4 rounded-xl shadow-lg shadow-blue-200">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Total Koleksi</p>
                        <h4 class="text-2xl font-bold"><?= $total_buku ?></h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="bg-emerald-500 text-white p-4 rounded-xl shadow-lg shadow-emerald-200">
                        <i class="fas fa-hand-holding-heart fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Total Peminjaman</p>
                        <h4 class="text-2xl font-bold"><?= $total_peminjaman ?></h4>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-5">
                    <div class="bg-amber-500 text-white p-4 rounded-xl shadow-lg shadow-amber-200">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Sedang Dipinjam</p>
                        <h4 class="text-2xl font-bold"><?= $peminjaman_aktif ?></h4>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Aksi Cepat</h3>
                    <div class="space-y-3">
                        <a href="buku.php" class="flex items-center gap-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                            <i class="fas fa-search text-blue-600"></i>
                            <span class="text-slate-700">Cari Buku</span>
                        </a>
                        <a href="peminjaman.php" class="flex items-center gap-3 p-3 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition">
                            <i class="fas fa-list text-emerald-600"></i>
                            <span class="text-slate-700">Lihat Peminjaman</span>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Aktivitas Terbaru</h3>
                    <div class="space-y-3">
                        <?php
                        $recent_peminjaman = mysqli_query($conn, "
                            SELECT peminjaman.*, buku.judul
                            FROM peminjaman
                            JOIN buku ON buku.id_buku = peminjaman.id_buku
                            WHERE peminjaman.id_anggota = '$user_id'
                            ORDER BY peminjaman.tgl_peminjaman DESC
                            LIMIT 3
                        ");

                        if (mysqli_num_rows($recent_peminjaman) > 0) {
                            while ($pem = mysqli_fetch_assoc($recent_peminjaman)) {
                                $status_color = $pem['status'] == 'dipinjam' ? 'text-amber-600' : 'text-green-600';
                                echo "
                                    <div class='flex items-center gap-3 p-3 bg-slate-50 rounded-lg'>
                                        <i class='fas fa-book text-slate-400'></i>
                                        <div class='flex-1'>
                                            <p class='text-sm font-semibold text-slate-800'>{$pem['judul']}</p>
                                            <p class='text-xs text-slate-500'>{$pem['tgl_peminjaman']}</p>
                                        </div>
                                        <span class='text-xs font-semibold $status_color'>{$pem['status']}</span>
                                    </div>
                                ";
                            }
                        } else {
                            echo "<p class='text-slate-500 text-sm'>Belum ada aktivitas peminjaman</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="mt-10 bg-emerald-600 rounded-3xl p-8 text-white flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-2/3">
                    <h3 class="text-2xl font-bold mb-2">Selamat Membaca! 📖</h3>
                    <p class="opacity-80 mb-4">Jelajahi koleksi buku kami dan nikmati pengalaman membaca yang menyenangkan.</p>
                </div>
                <div class="text-6xl opacity-20 hidden md:block">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
