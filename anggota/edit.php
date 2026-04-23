<?php
session_start();
include '../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota='$id'");
$d = mysqli_fetch_array($data);

if (!$d) {
    echo "<script>alert('Data anggota tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - Perpustakaan</title>
    <link rel="icon" href="/asset/image/logo.png" type="image/x-icon">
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
                <a href="../index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="../buku/ui_buku/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-book w-5"></i> Data Buku
                </a>
                <a href="index.php" class="flex items-center gap-3 bg-indigo-700 p-3 rounded-lg transition">
                    <i class="fas fa-users w-5"></i> Data Anggota
                </a>
                <a href="../peminjaman/ui_peminjaman/index.php" class="flex items-center gap-3 hover:bg-indigo-800 p-3 rounded-lg transition">
                    <i class="fas fa-exchange-alt w-5"></i> Peminjaman
                </a>
                <div class="pt-10">
                    <a href="../auth/logout.php" class="flex items-center gap-3 text-red-300 hover:text-red-100 p-3 transition">
                        <i class="fas fa-sign-out-alt w-5"></i> Keluar
                    </a>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-6 md:p-10">
            <div class="max-w-2xl mx-auto">
                <div class="flex items-center gap-4 mb-8">
                    <a href="index.php" class="text-slate-600 hover:text-slate-800">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h2 class="text-3xl font-bold text-slate-800">Edit Anggota</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
                    <form method="POST" class="space-y-6">
                        <div>
                            <label for="nim" class="block text-sm font-semibold text-slate-700 mb-2">NIM</label>
                            <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($d['nim']) ?>" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($d['nama']) ?>" required 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($d['email']) ?>" 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div>
                            <label for="no_telp" class="block text-sm font-semibold text-slate-700 mb-2">No. Telepon</label>
                            <input type="text" id="no_telp" name="no_telp" value="<?= htmlspecialchars($d['no_telp']) ?>" 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        
                        <div>
                            <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-2">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3" 
                                      class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"><?= htmlspecialchars($d['alamat']) ?></textarea>
                        </div>
                        
                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">Status</label>
                            <select id="status" name="status" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="aktif" <?= $d['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="nonaktif" <?= $d['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="flex gap-4 pt-6">
                            <button type="submit" name="update" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="index.php" 
                               class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <?php
    if (isset($_POST['update'])) {
        $nim = mysqli_real_escape_string($conn, $_POST['nim']);
        $nama = mysqli_real_escape_string($conn, $_POST['nama']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
        $status = $_POST['status'];
        
        // Validasi NIM unik (kecuali untuk data yang sedang diedit)
        $check_nim = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='$nim' AND id_anggota != '$id'");
        if (mysqli_num_rows($check_nim) > 0) {
            echo "<script>alert('NIM sudah digunakan oleh anggota lain!');</script>";
        } else {
            $query = "UPDATE anggota SET 
                     nim='$nim', 
                     nama='$nama', 
                     email='$email', 
                     no_telp='$no_telp', 
                     alamat='$alamat', 
                     status='$status' 
                     WHERE id_anggota='$id'";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Data anggota berhasil diupdate!'); window.location='index.php';</script>";
            } else {
                echo "<script>alert('Gagal mengupdate data anggota: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
    ?>
</body>
</html>