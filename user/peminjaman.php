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

// Initialize success/error messages
$success = "";
$error = "";

// Get user data
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    $username = $_SESSION['username'];
    $anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='$username'");
    if (mysqli_num_rows($anggota_query) > 0) {
        $anggota = mysqli_fetch_assoc($anggota_query);
        $_SESSION['user_id'] = $anggota['id_anggota'];
        $user_id = $anggota['id_anggota'];
    } else {
        // Jika tidak ditemukan dengan NIM, coba cari dengan username
        $anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE nama LIKE '%$username%' LIMIT 1");
        if (mysqli_num_rows($anggota_query) > 0) {
            $anggota = mysqli_fetch_assoc($anggota_query);
            $_SESSION['user_id'] = $anggota['id_anggota'];
            $user_id = $anggota['id_anggota'];
        }
    }
}

// Handle pengembalian buku
if (isset($_POST['kembali'])) {
    $id_peminjaman = mysqli_real_escape_string($conn, $_POST['id_peminjaman']);
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_kembali = date('Y-m-d');

    // Validasi bahwa peminjaman ini milik user
    $check = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman' AND id_anggota='$user_id' AND status='dipinjam'");
    
    if (mysqli_num_rows($check) > 0) {
        // Update peminjaman
        $update = mysqli_query($conn, "
            UPDATE peminjaman
            SET tgl_kembali_aktual = '$tgl_kembali', status = 'dikembalikan'
            WHERE id_peminjaman = '$id_peminjaman'
        ");

        if ($update) {
            // Update stok buku
            $stok_update = mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");
            if ($stok_update) {
                $success = "Buku berhasil dikembalikan! Terima kasih telah meminjam.";
                // Redirect untuk refresh data
                header("Location: peminjaman.php?success=1");
                exit;
            } else {
                $error = "Buku berhasil dikembalikan tetapi gagal update stok";
            }
        } else {
            $error = "Gagal mengembalikan buku: " . mysqli_error($conn);
        }
    } else {
        $error = "Peminjaman tidak ditemukan atau sudah dikembalikan!";
    }
}

// Get peminjaman data
$query = "
    SELECT peminjaman.*, buku.judul, buku.pengarang, buku.penerbit
    FROM peminjaman
    JOIN buku ON buku.id_buku = peminjaman.id_buku
    WHERE peminjaman.id_anggota = '$user_id'
    ORDER BY peminjaman.tgl_peminjaman DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Saya - Perpustakaan</title>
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
                <a href="index.php" class="flex items-center gap-3 hover:bg-emerald-800 p-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="buku.php" class="flex items-center gap-3 hover:bg-emerald-800 p-3 rounded-lg transition">
                    <i class="fas fa-book w-5"></i> Cari Buku
                </a>
                <a href="peminjaman.php" class="flex items-center gap-3 bg-emerald-700 p-3 rounded-lg transition">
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
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-4">
                    <a href="index.php" class="text-emerald-600 hover:text-emerald-800">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <h2 class="text-3xl font-bold text-slate-800">Riwayat Peminjaman</h2>
                </div>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2 animate-pulse">
                    <i class="fas fa-check-circle"></i> Buku berhasil dikembalikan! Terima kasih telah meminjam.
                </div>
            <?php endif; ?>

            <?php if (isset($success) && $success): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error) && $error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-200">
                    <h3 class="text-xl font-bold text-slate-800">Daftar Peminjaman</h3>
                    <p class="text-slate-500 text-sm">Riwayat peminjaman buku Anda</p>
                </div>

                <div class="overflow-x-auto">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <table class="w-full">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Buku</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal Pinjam</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal Kembali</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <?php while ($pem = mysqli_fetch_assoc($result)): ?>
                                    <tr class="hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div>
                                                <div class="text-sm font-semibold text-slate-900">
                                                    <?= htmlspecialchars($pem['judul']) ?>
                                                </div>
                                                <div class="text-sm text-slate-500">
                                                    <?= htmlspecialchars($pem['pengarang']) ?> - <?= htmlspecialchars($pem['penerbit']) ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-900">
                                            <?= date('d/m/Y', strtotime($pem['tgl_peminjaman'])) ?>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-900">
                                            <?php if (isset($pem['tgl_kembali_aktual']) && $pem['tgl_kembali_aktual']): ?>
                                                <?= date('d/m/Y', strtotime($pem['tgl_kembali_aktual'])) ?>
                                            <?php else: ?>
                                                <span class="text-slate-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                <?php
                                                if ($pem['status'] == 'dipinjam') {
                                                    echo 'bg-amber-100 text-amber-800';
                                                } elseif ($pem['status'] == 'dikembalikan') {
                                                    echo 'bg-green-100 text-green-800';
                                                } else {
                                                    echo 'bg-slate-100 text-slate-800';
                                                }
                                                ?>">
                                                <?php
                                                if ($pem['status'] == 'dipinjam') {
                                                    echo 'Dipinjam';
                                                } elseif ($pem['status'] == 'dikembalikan') {
                                                    echo 'Dikembalikan';
                                                } else {
                                                    echo $pem['status'];
                                                }
                                                ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php if ($pem['status'] == 'dipinjam'): ?>
                                                <form method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan buku \"<?= addslashes($pem['judul']) ?>\"?')">
                                                    <input type="hidden" name="id_peminjaman" value="<?= $pem['id_peminjaman'] ?>">
                                                    <input type="hidden" name="id_buku" value="<?= $pem['id_buku'] ?>">
                                                    <button type="submit" name="kembali"
                                                            class="bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition flex items-center gap-2 shadow-sm hover:shadow-md">
                                                        <i class="fas fa-undo"></i> Kembalikan
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-2 text-slate-500 text-sm">
                                                    <i class="fas fa-check-circle text-green-600"></i> Sudah dikembalikan
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="text-center py-12">
                            <i class="fas fa-book-open text-6xl text-slate-300 mb-4"></i>
                            <h3 class="text-xl font-semibold text-slate-600 mb-2">Belum ada peminjaman</h3>
                            <p class="text-slate-500 mb-4">Anda belum pernah meminjam buku</p>
                            <a href="buku.php" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold transition">
                                <i class="fas fa-search"></i> Cari Buku
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
