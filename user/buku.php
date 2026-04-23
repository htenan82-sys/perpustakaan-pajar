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
    $username = $_SESSION['username'];
    $anggota_query = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='$username'");
    if (mysqli_num_rows($anggota_query) > 0) {
        $anggota = mysqli_fetch_assoc($anggota_query);
        $_SESSION['user_id'] = $anggota['id_anggota'];
        $user_id = $anggota['id_anggota'];
    }
}

// Handle peminjaman
if (isset($_POST['pinjam'])) {
    $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    $tgl_peminjaman = date('Y-m-d');
    $tgl_kembali_rencana = date('Y-m-d', strtotime('+7 days'));

    // Cek apakah buku tersedia
    $cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
    $stok = mysqli_fetch_assoc($cek_stok)['stok'];

    if ($stok > 0) {
        // Insert peminjaman
        $insert = mysqli_query($conn, "
            INSERT INTO peminjaman (id_buku, id_anggota, tgl_peminjaman, tgl_kembali_rencana, status)
            VALUES ('$id_buku', '$user_id', '$tgl_peminjaman', '$tgl_kembali_rencana', 'dipinjam')
        ");

        if ($insert) {
            // Update stok
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'");
            $success = "Buku berhasil dipinjam!";
        } else {
            $error = "Gagal meminjam buku";
        }
    } else {
        $error = "Buku tidak tersedia";
    }
}

// Handle pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

$query = "SELECT * FROM buku WHERE 1=1";
if ($search) {
    $query .= " AND (judul LIKE '%$search%' OR pengarang LIKE '%$search%' OR penerbit LIKE '%$search%')";
}
if ($category) {
    $query .= " AND kategori = '$category'";
}
$query .= " ORDER BY judul ASC";

$result = mysqli_query($conn, $query);

// Get categories for filter
$categories = mysqli_query($conn, "SELECT DISTINCT kategori FROM buku ORDER BY kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Buku - Perpustakaan</title>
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
                <a href="buku.php" class="flex items-center gap-3 bg-emerald-700 p-3 rounded-lg transition">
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
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-4">
                    <a href="index.php" class="text-emerald-600 hover:text-emerald-800">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                    <h2 class="text-3xl font-bold text-slate-800">Cari & Pinjam Buku</h2>
                </div>
            </div>

            <?php if (isset($success)): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> <?= $success ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- Search Form -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
                <form method="GET" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                               placeholder="Cari judul, pengarang, atau penerbit..."
                               class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                    </div>
                    <div class="md:w-48">
                        <select name="category" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                            <option value="">Semua Kategori</option>
                            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?= $cat['kategori'] ?>" <?= $category == $cat['kategori'] ? 'selected' : '' ?>>
                                    <?= $cat['kategori'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-semibold transition">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </form>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($buku = mysqli_fetch_assoc($result)): ?>
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-slate-800 mb-2 line-clamp-2">
                                            <?= htmlspecialchars($buku['judul']) ?>
                                        </h3>
                                        <p class="text-sm text-slate-600 mb-1">
                                            <i class="fas fa-user"></i> <?= htmlspecialchars($buku['pengarang']) ?>
                                        </p>
                                        <p class="text-sm text-slate-600 mb-1">
                                            <i class="fas fa-building"></i> <?= htmlspecialchars($buku['penerbit']) ?>
                                        </p>
                                        <p class="text-sm text-slate-600 mb-2">
                                            <i class="fas fa-tag"></i> <?= htmlspecialchars($buku['kategori']) ?>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                            <?= $buku['stok'] > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                            Stok: <?= $buku['stok'] ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if ($buku['stok'] > 0): ?>
                                    <form method="POST" class="mt-4">
                                        <input type="hidden" name="id_buku" value="<?= $buku['id_buku'] ?>">
                                        <button type="submit" name="pinjam"
                                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg font-semibold transition">
                                            <i class="fas fa-hand-holding-heart"></i> Pinjam Buku
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button disabled class="w-full bg-slate-300 text-slate-500 py-2 rounded-lg font-semibold cursor-not-allowed">
                                        <i class="fas fa-times"></i> Tidak Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-search text-6xl text-slate-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-slate-600 mb-2">Tidak ada buku ditemukan</h3>
                        <p class="text-slate-500">Coba ubah kata kunci pencarian atau filter kategori</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

</body>
</html>
