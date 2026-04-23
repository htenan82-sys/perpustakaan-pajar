<?php
session_start();
include '../../koneksi.php';

function ensureBookColumns($conn) {
    $columns = ['cover_image', 'file_path'];
    foreach ($columns as $column) {
        $res = mysqli_query($conn, "SHOW COLUMNS FROM buku LIKE '$column'");
        if ($res && mysqli_num_rows($res) === 0) {
            mysqli_query($conn, "ALTER TABLE buku ADD COLUMN $column VARCHAR(255) DEFAULT NULL");
        }
    }
}

ensureBookColumns($conn);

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
    $cover_name = $book['cover_image'];
    $file_name = $book['file_path'];

    $upload_dir_covers = __DIR__ . '/../../uploads/covers';
    $upload_dir_files = __DIR__ . '/../../uploads/files';
    if (!is_dir($upload_dir_covers)) {
        mkdir($upload_dir_covers, 0755, true);
    }
    if (!is_dir($upload_dir_files)) {
        mkdir($upload_dir_files, 0755, true);
    }

    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $cover_tmp = $_FILES['cover_image']['tmp_name'];
        $cover_ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        $allowed_cover = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($cover_ext, $allowed_cover)) {
            $error = 'Format cover harus JPG, JPEG, PNG, atau WEBP.';
        } elseif ($_FILES['cover_image']['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran cover maksimal 2MB.';
        } else {
            if (!empty($cover_name) && file_exists($upload_dir_covers . '/' . $cover_name)) {
                unlink($upload_dir_covers . '/' . $cover_name);
            }
            $cover_name = 'cover_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $cover_ext;
            move_uploaded_file($cover_tmp, $upload_dir_covers . '/' . $cover_name);
        }
    }

    if (isset($_FILES['custom_file']) && $_FILES['custom_file']['error'] === UPLOAD_ERR_OK && !isset($error)) {
        $file_tmp = $_FILES['custom_file']['tmp_name'];
        $file_ext = strtolower(pathinfo($_FILES['custom_file']['name'], PATHINFO_EXTENSION));
        $allowed_files = ['pdf', 'epub', 'mobi', 'doc', 'docx', 'txt'];

        if (!in_array($file_ext, $allowed_files)) {
            $error = 'Format file harus PDF, EPUB, MOBI, DOC, DOCX, atau TXT.';
        } elseif ($_FILES['custom_file']['size'] > 20 * 1024 * 1024) {
            $error = 'Ukuran file maksimal 20MB.';
        } else {
            if (!empty($file_name) && file_exists($upload_dir_files . '/' . $file_name)) {
                unlink($upload_dir_files . '/' . $file_name);
            }
            $file_name = 'bookfile_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
            move_uploaded_file($file_tmp, $upload_dir_files . '/' . $file_name);
        }
    }

    // Validasi input
    if (empty($judul) || empty($pengarang) || empty($penerbit) || empty($stok)) {
        $error = $error ?? "Judul, Pengarang, Penerbit, dan Stok harus diisi!";
    }

    if (!isset($error)) {
        $update = mysqli_query($conn, "
            UPDATE buku SET
                judul = '$judul',
                pengarang = '$pengarang',
                penerbit = '$penerbit',
                tahun_terbit = $tahun_terbit,
                isbn = '$isbn',
                kategori = '$kategori',
                stok = $stok,
                lokasi = '$lokasi',
                cover_image = " . ($cover_name ? "'$cover_name'" : 'NULL') . ",
                file_path = " . ($file_name ? "'$file_name'" : 'NULL') . "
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

                <form method="POST" enctype="multipart/form-data" class="space-y-4">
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Cover Buku</label>
                            <?php if (!empty($book['cover_image'])): ?>
                                <img src="../../uploads/covers/<?= htmlspecialchars($book['cover_image']) ?>" alt="Cover buku" class="mb-3 w-32 h-40 object-cover rounded-lg shadow-sm">
                            <?php endif; ?>
                            <input type="file" name="cover_image" accept="image/png,image/jpeg,image/webp"
                                class="w-full text-sm text-slate-700 border border-slate-300 rounded-lg p-2 file:bg-indigo-600 file:text-white file:px-4 file:py-2 file:rounded-lg">
                            <p class="text-xs text-slate-500 mt-2">Upload cover baru untuk mengganti cover saat ini.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">File Buku</label>
                            <?php if (!empty($book['file_path'])): ?>
                                <a href="../../uploads/files/<?= htmlspecialchars($book['file_path']) ?>" class="text-indigo-600 hover:text-indigo-800 underline mb-3 inline-block" target="_blank">Lihat file saat ini</a>
                            <?php endif; ?>
                            <input type="file" name="custom_file" accept=".pdf,.epub,.mobi,.doc,.docx,.txt"
                                class="w-full text-sm text-slate-700 border border-slate-300 rounded-lg p-2 file:bg-slate-600 file:text-white file:px-4 file:py-2 file:rounded-lg">
                            <p class="text-xs text-slate-500 mt-2">Upload file baru untuk mengganti file saat ini.</p>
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
