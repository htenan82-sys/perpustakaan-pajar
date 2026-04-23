<?php
session_start();
include '../../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// Get book ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id == 0) {
    header("Location: index.php");
    exit;
}

// Get book data
$book_query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = $id");
if (mysqli_num_rows($book_query) == 0) {
    header("Location: index.php?error=Buku tidak ditemukan");
    exit;
}
$book = mysqli_fetch_assoc($book_query);

// Handle form submission
if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = isset($_POST['tahun_terbit']) ? (int)$_POST['tahun_terbit'] : 0;
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok = (int)$_POST['stok'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);

    // Validasi input
    if (empty($judul) || empty($pengarang) || empty($penerbit) || empty($stok)) {
        $error = "Judul, Pengarang, Penerbit, dan Stok harus diisi!";
    } else {
        $update = mysqli_query($conn, "
            UPDATE buku SET
                judul = '$judul',
                pengarang = '$pengarang',
                penerbit = '$penerbit',
                tahun_terbit = $tahun_terbit,
                isbn = '$isbn',
                kategori = '$kategori',
                stok = $stok,
                lokasi = '$lokasi'
            WHERE id_buku = $id
        ");

        if ($update) {
            header("Location: index.php?success=Buku berhasil diperbarui");
            exit;
        } else {
            $error = "Gagal memperbarui buku: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan</title>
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
                <a href="../../index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="index.php" class="flex items-center gap-3 bg-indigo-700 p-3 rounded-lg transition">
                    <i class="fas fa-book w-5"></i> Data Buku
                </a>
                <a href="../../anggota/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-users w-5"></i> Data Anggota
                </a>
                <a href="../../peminjaman/ui_peminjaman/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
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
            <div class="mb-6">
                <a href="index.php" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Kembali ke Data Buku
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 max-w-2xl">
                <h2 class="text-3xl font-bold text-slate-800 mb-6">Edit Buku</h2>

                <?php if (isset($error)): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Judul *</label>
                            <input type="text" name="judul" required value="<?= htmlspecialchars($book['judul']) ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Masukkan judul buku">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Pengarang *</label>
                            <input type="text" name="pengarang" required value="<?= htmlspecialchars($book['pengarang']) ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Masukkan nama pengarang">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Penerbit *</label>
                            <input type="text" name="penerbit" required value="<?= htmlspecialchars($book['penerbit']) ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Masukkan nama penerbit">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" min="1900" value="<?= $book['tahun_terbit'] ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Tahun terbit">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">ISBN</label>
                            <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn'] ?? '') ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="ISBN">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                            <input type="text" name="kategori" value="<?= htmlspecialchars($book['kategori'] ?? '') ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Contoh: Pemrograman, Web, Database">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Stok *</label>
                            <input type="number" name="stok" required min="0" value="<?= $book['stok'] ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Jumlah stok">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Lokasi</label>
                            <input type="text" name="lokasi" value="<?= htmlspecialchars($book['lokasi'] ?? '') ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Lokasi rak (contoh: Rak A1)">
                        </div>
                    </div>

                    <div class="flex gap-3 pt-6">
                        <button type="submit" name="simpan"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition flex items-center gap-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="index.php"
                            class="bg-slate-300 hover:bg-slate-400 text-slate-800 px-6 py-2 rounded-lg font-semibold transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
