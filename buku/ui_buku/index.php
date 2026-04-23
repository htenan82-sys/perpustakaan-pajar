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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Perpustakaan</title>
    <link rel="icon" href="../../assets/image/logo.png" type="image/x-icon">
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
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-bold text-slate-800">Data Buku</h2>
                <a href="tambah.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Buku
                </a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <!-- Search Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
                <form method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">Cari Buku</label>
                        <input type="text" id="search" name="search" 
                               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" 
                               placeholder="Cari berdasarkan judul, pengarang, penerbit, atau kategori..."
                               class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                        <a href="index.php" class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-times"></i> Reset
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
                
                <?php
                // Get total count for display
                $total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku");
                $total_all = mysqli_fetch_assoc($total_query)['total'];
                
                // Handle search functionality
                $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                $where_clause = '';
                
                if (!empty($search)) {
                    $where_clause = "WHERE (judul LIKE '%$search%' OR pengarang LIKE '%$search%' OR penerbit LIKE '%$search%' OR kategori LIKE '%$search%' OR isbn LIKE '%$search%')";
                }
                
                $data = mysqli_query($conn, "SELECT * FROM buku $where_clause ORDER BY judul ASC");
                $search_count = mysqli_num_rows($data);
                
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    echo "<div class='mt-4 text-sm text-slate-600'>";
                    echo "<i class='fas fa-info-circle mr-2'></i>";
                    echo "Menampilkan $search_count dari $total_all buku untuk pencarian \"" . htmlspecialchars($_GET['search']) . "\"";
                    echo "</div>";
                } else {
                    echo "<div class='mt-4 text-sm text-slate-600'>";
                    echo "<i class='fas fa-book mr-2'></i>";
                    echo "Total $total_all buku terdaftar";
                    echo "</div>";
                }
                ?>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Cover</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Judul</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Pengarang</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Penerbit</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">File</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Kategori</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-slate-700">Stok</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-slate-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        if ($search_count == 0) {
                            $colspan = '9';
                            $message = empty($search) ? 'Tidak ada data buku' : 'Tidak ada buku yang ditemukan untuk "' . htmlspecialchars($search) . '"';
                            echo "<tr><td colspan='$colspan' class='px-6 py-4 text-center text-slate-500'>$message</td></tr>";
                        } else {
                            // Reset pointer to beginning
                            mysqli_data_seek($data, 0);
                            while ($d = mysqli_fetch_array($data)) {
                                $stok_color = $d['stok'] > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                                $coverUrl = !empty($d['cover_image']) ? '../../uploads/covers/' . $d['cover_image'] : '';
                                $fileUrl = !empty($d['file_path']) ? '../../uploads/files/' . $d['file_path'] : '';
                                echo "
                                    <tr class='border-t hover:bg-slate-50'>
                                        <td class='px-6 py-3 text-sm'>$no</td>
                                        <td class='px-6 py-3 text-sm'>
                                            " . (!empty($coverUrl) ? "<img src='$coverUrl' alt='Cover' class='w-14 h-18 object-cover rounded-lg shadow-sm'>" : "<span class='text-slate-400 text-xs'>Tidak ada</span>") . "
                                        </td>
                                        <td class='px-6 py-3 text-sm font-semibold'>{$d['judul']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['pengarang']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['penerbit']}</td>
                                        <td class='px-6 py-3 text-sm'>" . (!empty($fileUrl) ? "<a href='$fileUrl' class='text-indigo-600 hover:text-indigo-800 underline' target='_blank'>Download</a>" : "<span class='text-slate-400 text-xs'>-</span>") . "</td>
                                        <td class='px-6 py-3 text-sm'>{$d['kategori']}</td>
                                        <td class='px-6 py-3 text-center'><span class='$stok_color px-3 py-1 rounded-full text-xs font-semibold'>{$d['stok']}</span></td>
                                        <td class='px-6 py-3 text-center text-sm space-x-2'>
                                            <a href='edit.php?id={$d['id_buku']}' class='inline-block text-blue-600 hover:text-blue-800 p-2'><i class='fas fa-edit'></i></a>
                                            <a href='hapus.php?id={$d['id_buku']}' class='inline-block text-red-600 hover:text-red-800 p-2'><i class='fas fa-trash'></i></a>
                                        </td>
                                    </tr>";
                                $no++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>