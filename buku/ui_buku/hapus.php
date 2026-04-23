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
    header("Location: index.php?error=ID buku tidak valid");
    exit;
}

// Get book data for confirmation
$book_query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = $id");
if (mysqli_num_rows($book_query) == 0) {
    header("Location: index.php?error=Buku tidak ditemukan");
    exit;
}
$book = mysqli_fetch_assoc($book_query);

// Handle deletion
if (isset($_POST['confirm'])) {
    // Delete book
    $delete = mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");
    
    if ($delete) {
        $cover_path = __DIR__ . '/../../uploads/covers/' . $book['cover_image'];
        $file_path = __DIR__ . '/../../uploads/files/' . $book['file_path'];
        if (!empty($book['cover_image']) && file_exists($cover_path)) {
            unlink($cover_path);
        }
        if (!empty($book['file_path']) && file_exists($file_path)) {
            unlink($file_path);
        }
        header("Location: index.php?success=Buku berhasil dihapus");
        exit;
    } else {
        $error = "Gagal menghapus buku: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Buku - Perpustakaan</title>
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

        <main class="flex-1 p-6 md:p-10 flex items-center justify-center">
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-8 max-w-md w-full">
                <div class="text-center mb-6">
                    <div class="bg-red-100 text-red-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800">Hapus Buku?</h2>
                </div>

                <?php if (isset($error)): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <div class="bg-slate-50 rounded-lg p-4 mb-6">
                    <div class="mb-3">
                        <p class="text-xs text-slate-600 uppercase">Judul</p>
                        <p class="text-lg font-semibold text-slate-900"><?= htmlspecialchars($book['judul']) ?></p>
                    </div>
                    <div class="mb-3">
                        <p class="text-xs text-slate-600 uppercase">Pengarang</p>
                        <p class="text-slate-700"><?= htmlspecialchars($book['pengarang']) ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-600 uppercase">Penerbit</p>
                        <p class="text-slate-700"><?= htmlspecialchars($book['penerbit']) ?></p>
                    </div>
                </div>

                <p class="text-slate-600 text-center mb-6 text-sm">
                    Anda yakin ingin menghapus buku ini? Data yang dihapus tidak dapat dikembalikan.
                </p>

                <form method="POST" class="flex gap-3">
                    <button type="submit" name="confirm"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                    <a href="index.php"
                        class="flex-1 bg-slate-300 hover:bg-slate-400 text-slate-800 px-4 py-2 rounded-lg font-semibold transition text-center">
                        Batal
                    </a>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
