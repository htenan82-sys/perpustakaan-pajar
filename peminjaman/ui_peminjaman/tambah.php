<?php
session_start();
include '../../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// Get anggota and buku data
$anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE status='aktif'");
$buku_query = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");

// Handle form submission
if (isset($_POST['simpan'])) {
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $id_anggota = mysqli_real_escape_string($conn, $_POST['id_anggota']);
    $tgl_peminjaman = mysqli_real_escape_string($conn, $_POST['tgl_peminjaman']);
    $tgl_kembali_rencana = mysqli_real_escape_string($conn, $_POST['tgl_kembali_rencana']);

    // Insert data
    $insert = mysqli_query($conn, "
        INSERT INTO peminjaman (id_buku, id_anggota, tgl_peminjaman, tgl_kembali_rencana, status)
        VALUES ('$id_buku', '$id_anggota', '$tgl_peminjaman', '$tgl_kembali_rencana', 'dipinjam')
    ");

    if ($insert) {
        // Update stok buku
        mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
        header("Location: index.php?success=1");
    } else {
        $error = "Gagal menambah data peminjaman";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman - Perpustakaan</title>
    <!-- <link rel="icon" href="../assets/1.png"> -->
   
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
                <a href="../../index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="../../buku/ui_buku/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-book w-5"></i> Data Buku
                </a>
                <a href="../../anggota/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-users w-5"></i> Data Anggota
                </a>
                <a href="index.php" class="flex items-center gap-3 bg-indigo-700 p-3 rounded-lg transition">
                    <i class="fas fa-exchange-alt w-5"></i> Peminjaman
                </a>
                <div class="pt-10">
                    <a href="../../auth/logout.php" class="flex items-center gap-3 text-red-300 hover:text-red-100 p-3 transition">
                        <i class="fas fa-sign-out-alt w-5"></i> Keluar
                    </a>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-4">
                    <a href="index.php" class="text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <h2 class="text-3xl font-bold text-slate-800">Tambah Peminjaman</h2>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 max-w-2xl">
                <?php if (isset($error)): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-user"></i> Nama Anggota
                        </label>
                        <select name="id_anggota" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">-- Pilih Anggota --</option>
                            <?php while ($anggota = mysqli_fetch_assoc($anggota_query)): ?>
                                <option value="<?= $anggota['id_anggota'] ?>">
                                    <?= $anggota['nama'] ?> (<?= $anggota['nim'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-book"></i> Judul Buku
                        </label>
                        <select name="id_buku" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="">-- Pilih Buku --</option>
                            <?php while ($buku = mysqli_fetch_assoc($buku_query)): ?>
                                <option value="<?= $buku['id_buku'] ?>">
                                    <?= $buku['judul'] ?> (Stok: <?= $buku['stok'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-calendar"></i> Tanggal Peminjaman
                        </label>
                        <input type="date" name="tgl_peminjaman" required value="<?= date('Y-m-d') ?>" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            <i class="fas fa-calendar-check"></i> Tanggal Kembali Rencana
                        </label>
                        <input type="date" name="tgl_kembali_rencana" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" name="simpan" class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-semibold transition">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="index.php" class="flex-1 bg-slate-300 hover:bg-slate-400 text-slate-800 py-2 rounded-lg font-semibold transition text-center">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
