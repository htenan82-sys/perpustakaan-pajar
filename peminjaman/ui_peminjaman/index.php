<?php
session_start();
include '../../koneksi.php';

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
    <title>Data Peminjaman - Perpustakaan</title>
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
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-3xl font-bold text-slate-800">Data Peminjaman</h2>
                <a href="tambah.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Peminjaman
                </a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <?php
                    if ($_GET['success'] == 'return') {
                        echo "Buku berhasil dikembalikan!";
                    } else {
                        echo "Data peminjaman berhasil ditambahkan!";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <!-- Search Bar -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
                <form method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">Cari Peminjaman</label>
                        <input type="text" id="search" name="search" 
                               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" 
                               placeholder="Cari berdasarkan nama peminjam atau judul buku..."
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
                $total_query = mysqli_query($conn, "
                    SELECT COUNT(*) as total FROM peminjaman 
                    JOIN anggota ON anggota.id_anggota = peminjaman.id_anggota
                    JOIN buku ON buku.id_buku = peminjaman.id_buku
                ");
                $total_all = mysqli_fetch_assoc($total_query)['total'];
                
                // Handle search functionality
                $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
                $where_clause = '';
                
                if (!empty($search)) {
                    $where_clause = "AND (anggota.nama LIKE '%$search%' OR buku.judul LIKE '%$search%')";
                }
                
                $data = mysqli_query($conn, "
                    SELECT peminjaman.*, anggota.nama, buku.judul
                    FROM peminjaman 
                    JOIN anggota ON anggota.id_anggota = peminjaman.id_anggota
                    JOIN buku ON buku.id_buku = peminjaman.id_buku
                    WHERE 1=1 $where_clause
                    ORDER BY peminjaman.tgl_peminjaman DESC
                ");
                $search_count = mysqli_num_rows($data);
                
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                    echo "<div class='mt-4 text-sm text-slate-600'>";
                    echo "<i class='fas fa-info-circle mr-2'></i>";
                    echo "Menampilkan $search_count dari $total_all peminjaman untuk pencarian \"" . htmlspecialchars($_GET['search']) . "\"";
                    echo "</div>";
                } else {
                    echo "<div class='mt-4 text-sm text-slate-600'>";
                    echo "<i class='fas fa-exchange-alt mr-2'></i>";
                    echo "Total $total_all data peminjaman";
                    echo "</div>";
                }
                ?>
            </div>

            <!-- PDF Export Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800">Ekspor Laporan PDF</h3>
                        <p class="text-sm text-slate-600">Generate laporan peminjaman dalam format PDF</p>
                    </div>
                    <div class="flex gap-4">
                        <form method="GET" action="generate_pdf.php" class="flex gap-2">
                            <select name="status" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                <option value="all">Semua Status</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="dikembalikan">Dikembalikan</option>
                            </select>
                            <select name="bulan" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                <option value="">Semua Bulan</option>
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="03">Maret</option>
                                <option value="04">April</option>
                                <option value="05">Mei</option>
                                <option value="06">Juni</option>
                                <option value="07">Juli</option>
                                <option value="08">Agustus</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                            <select name="tahun" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                <?php
                                $current_year = date('Y');
                                for ($year = $current_year; $year >= $current_year - 5; $year--) {
                                    echo "<option value='$year'>$year</option>";
                                }
                                ?>
                            </select>
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-slate-100 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">No</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Nama Peminjam</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Judul Buku</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Tgl Peminjaman</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Tgl Kembali</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
                            <th class="px-6 py-3 text-center text-sm font-semibold text-slate-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;

                        if ($search_count == 0) {
                            $colspan = empty($search) ? '7' : '7';
                            $message = empty($search) ? 'Tidak ada data peminjaman' : 'Tidak ada peminjaman yang ditemukan untuk "' . htmlspecialchars($search) . '"';
                            echo "<tr><td colspan='$colspan' class='px-6 py-4 text-center text-slate-500'>$message</td></tr>";
                        } else {
                            // Reset pointer to beginning
                            mysqli_data_seek($data, 0);
                            while ($d = mysqli_fetch_array($data)) {
                                $status_color = $d['status'] == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800';
                                echo "
                                    <tr class='border-t hover:bg-slate-50'>
                                        <td class='px-6 py-3 text-sm'>$no</td>
                                        <td class='px-6 py-3 text-sm'>{$d['nama']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['judul']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['tgl_peminjaman']}</td>
                                        <td class='px-6 py-3 text-sm'>{$d['tgl_kembali_rencana']}</td>
                                        <td class='px-6 py-3 text-sm'><span class='$status_color px-3 py-1 rounded-full text-xs font-semibold'>" . ucfirst($d['status']) . "</span></td>
                                        <td class='px-6 py-3 text-sm text-center'>
                                            <a href='print.php?id={$d['id_peminjaman']}' target='_blank' class='text-slate-600 hover:text-slate-900 mr-3 inline-flex items-center gap-2'>
                                                <i class='fas fa-print'></i> Cetak
                                            </a>
                                            " .
                                            ($d['status'] == 'dipinjam' ? "<a href='kembali.php?id=" . $d['id_peminjaman'] . "' class='text-blue-600 hover:text-blue-800 inline-flex items-center gap-2'><i class='fas fa-check'></i> Kembali</a>" : "") .
                                            "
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
?>