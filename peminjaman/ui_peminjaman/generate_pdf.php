<?php
session_start();
require_once '../../../vendor/autoload.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../koneksi.php';

// Import Dompdf
use Dompdf\Dompdf;
use Dompdf\Options;

// Setup Dompdf options
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');

// Initialize Dompdf
$dompdf = new Dompdf($options);

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Build query based on filters
$where_clause = "WHERE 1=1";

if ($status_filter !== 'all') {
    $where_clause .= " AND peminjaman.status = '$status_filter'";
}

if (!empty($bulan_filter) && !empty($tahun_filter)) {
    $where_clause .= " AND MONTH(peminjaman.tgl_peminjaman) = '$bulan_filter' AND YEAR(peminjaman.tgl_peminjaman) = '$tahun_filter'";
} elseif (!empty($tahun_filter)) {
    $where_clause .= " AND YEAR(peminjaman.tgl_peminjaman) = '$tahun_filter'";
}

// Get data
$query = "
    SELECT peminjaman.*, anggota.nama, anggota.nim, buku.judul, buku.pengarang
    FROM peminjaman
    JOIN anggota ON anggota.id_anggota = peminjaman.id_anggota
    JOIN buku ON buku.id_buku = peminjaman.id_buku
    $where_clause
    ORDER BY peminjaman.tgl_peminjaman DESC
";

$result = mysqli_query($conn, $query);

// Generate HTML content for PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-section td {
            padding: 5px;
            vertical-align: top;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        .table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .status-dipinjam {
            background-color: #fff3cd;
            color: #856404;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .status-dikembalikan {
            background-color: #d4edda;
            color: #155724;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PERPUSTAKAAN LIB-APP</h1>
        <p>Laporan Data Peminjaman</p>
        <p>Periode: ';

if (!empty($bulan_filter) && !empty($tahun_filter)) {
    $nama_bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    $html .= $nama_bulan[$bulan_filter] . ' ' . $tahun_filter;
} elseif (!empty($tahun_filter)) {
    $html .= 'Tahun ' . $tahun_filter;
} else {
    $html .= 'Semua Periode';
}

$html .= '</p>
    </div>

    <div class="info-section">
        <table>
            <tr>
                <td width="15%"><strong>Tanggal Cetak:</strong></td>
                <td>' . date('d/m/Y H:i:s') . '</td>
                <td width="15%"><strong>Status Filter:</strong></td>
                <td>' . ucfirst($status_filter) . '</td>
            </tr>
        </table>
    </div>';

if (mysqli_num_rows($result) > 0) {
    $html .= '
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIM</th>
                <th width="20%">Nama Peminjam</th>
                <th width="25%">Judul Buku</th>
                <th width="15%">Pengarang</th>
                <th width="10%">Tgl Pinjam</th>
                <th width="10%">Tgl Kembali</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>';

    $no = 1;
    $total_dipinjam = 0;
    $total_dikembalikan = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        $status_class = $row['status'] == 'dipinjam' ? 'status-dipinjam' : 'status-dikembalikan';
        $status_text = ucfirst($row['status']);

        if ($row['status'] == 'dipinjam') {
            $total_dipinjam++;
        } else {
            $total_dikembalikan++;
        }

        $html .= "
            <tr>
                <td>{$no}</td>
                <td>{$row['nim']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['judul']}</td>
                <td>{$row['pengarang']}</td>
                <td>" . date('d/m/Y', strtotime($row['tgl_peminjaman'])) . "</td>
                <td>" . date('d/m/Y', strtotime($row['tgl_kembali_rencana'])) . "</td>
                <td><span class='{$status_class}'>{$status_text}</span></td>
            </tr>";
        $no++;
    }

    $html .= '
        </tbody>
    </table>

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        Total Peminjaman: ' . ($total_dipinjam + $total_dikembalikan) . '<br>
        Masih Dipinjam: ' . $total_dipinjam . '<br>
        Sudah Dikembalikan: ' . $total_dikembalikan . '
    </div>';
} else {
    $html .= '
    <div style="text-align: center; padding: 50px; border: 1px solid #ccc; margin: 20px 0;">
        <p><strong>Tidak ada data peminjaman ditemukan untuk kriteria yang dipilih.</strong></p>
    </div>';
}

$html .= '
    <div class="footer">
        <p>Dicetak melalui Sistem Manajemen Perpustakaan LIB-APP</p>
        <p>&copy; ' . date('Y') . ' - Sistem Perpustakaan Digital</p>
    </div>
</body>
</html>';

// Load HTML content
$dompdf->loadHtml($html);

// Set paper size and orientation
$dompdf->setPaper('A4', 'landscape');

// Render PDF
$dompdf->render();

// Generate filename
$filename = 'laporan_peminjaman_';
if (!empty($bulan_filter) && !empty($tahun_filter)) {
    $filename .= $tahun_filter . '_' . $bulan_filter;
} elseif (!empty($tahun_filter)) {
    $filename .= $tahun_filter;
} else {
    $filename .= 'semua_periode';
}
$filename .= '_' . date('d-m-Y_H-i-s') . '.pdf';

// Output PDF
$dompdf->stream($filename, array('Attachment' => true));
exit();
?>