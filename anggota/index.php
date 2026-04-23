<?php
session_start();
include '../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Perpustakaan</title>
    <link rel="icon" href="../assets/image/logo.png" type="image/x-icon">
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
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-bold text-slate-800">Data Anggota</h2>
                <a href="tambah.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Anggota
                </a>
            </div>

            <!-- Search Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
                <form method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">Cari Anggota</label>
                        <input type="text" id="search" name="search" 
                               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" 
                               placeholder="Cari berdasarkan NIM, nama, atau email..."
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
                $total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota");
                $total_all = mysqli_fetch_assoc($total_query)['total'];
                
                // Handle search functionality
                $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                $where_clause = '';
                
                if (!empty($search)) {
                    $where_clause = "WHERE (nim LIKE '%$search%' OR nama LIKE '%$search%' OR email LIKE '%$search%' OR no_telp LIKE '%$search%')";
                }
                
                $data = mysqli_query($conn, "SELECT * FROM anggota $where_clause ORDER BY nama ASC");
                $search_count = mysqli_num_rows($data);
                
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    echo "<div class='mt-4 text-sm text-slate-600'>";
                    echo "<i class='fas fa-info-circle mr-2'></i>";
                    echo "Menampilkan $search_count dari $total_all anggota untuk pencarian \"" . htmlspecialchars($_GET['search']) . "\"";
                    echo "</div>";
                } else {
                    echo "<div class='mt-4 text-sm text-slate-600'>";
                    echo "<i class='fas fa-users mr-2'></i>";
                    echo "Total $total_all anggota terdaftar";
                    echo "</div>";
                }
                ?>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">NIM</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Nama</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Email</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">No. Telp</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-slate-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        if ($search_count == 0) {
                            $colspan = empty($search) ? '7' : '7';
                            $message = empty($search) ? 'Tidak ada data anggota' : 'Tidak ada anggota yang ditemukan untuk "' . htmlspecialchars($search) . '"';
                            echo "<tr><td colspan='$colspan' class='px-6 py-4 text-center text-slate-500'>$message</td></tr>";
                        } else {
                            // Reset pointer to beginning
                            mysqli_data_seek($data, 0);
                            while ($d = mysqli_fetch_array($data)) {
                                $status_color = $d['status'] == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                                echo "
                                    <tr class='border-t hover:bg-slate-50'>
                                        <td class='px-6 py-3 text-sm'>$no</td>
                                        <td class='px-6 py-3 text-sm font-semibold'>{$d['nim']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['nama']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['email']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['no_telp']}</td>
                                        <td class='px-6 py-3 text-sm'><span class='$status_color px-3 py-1 rounded-full text-xs font-semibold'>" . ucfirst($d['status']) . "</span></td>
                                        <td class='px-6 py-3 text-center text-sm space-x-2'>
                                            <a href='edit.php?id={$d['id_anggota']}' class='text-blue-600 hover:text-blue-800'><i class='fas fa-edit'></i></a>
                                            <a href='hapus.php?id={$d['id_anggota']}' class='text-red-600 hover:text-red-800' onclick='return confirm(\"Yakin ingin menghapus anggota {$d['nama']}?\")' ><i class='fas fa-trash'></i></a>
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
    </div>

</body>
</html>