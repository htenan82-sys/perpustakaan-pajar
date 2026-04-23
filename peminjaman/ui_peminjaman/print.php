<?php
session_start();
include '../../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header('Location: ../../auth/login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) {
    header('Location: index.php?error=ID peminjaman tidak valid');
    exit;
}

$query = mysqli_query($conn, "SELECT peminjaman.*, anggota.nama, anggota.nim, buku.judul, buku.pengarang, buku.penerbit
    FROM peminjaman
    JOIN anggota ON anggota.id_anggota = peminjaman.id_anggota
    JOIN buku ON buku.id_buku = peminjaman.id_buku
    WHERE peminjaman.id_peminjaman = $id");

if (mysqli_num_rows($query) === 0) {
    header('Location: index.php?error=Peminjaman tidak ditemukan');
    exit;
}

$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Peminjaman #<?= htmlspecialchars($data['id_peminjaman']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 24px; color: #202124; }
        .container { max-width: 900px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 4px 0; color: #555; }
        .info-box { border: 1px solid #ddd; border-radius: 12px; padding: 18px; margin-bottom: 24px; }
        .info-box table { width: 100%; border-collapse: collapse; }
        .info-box th, .info-box td { text-align: left; padding: 8px 6px; vertical-align: top; }
        .info-box th { width: 170px; color: #444; }
        .summary { margin-top: 24px; display: flex; justify-content: space-between; gap: 18px; }
        .summary-item { flex: 1; border: 1px solid #ddd; border-radius: 12px; padding: 16px; }
        .summary-item h3 { margin: 0 0 8px; font-size: 16px; }
        .summary-item p { margin: 0; font-size: 14px; color: #333; }
        .note { margin-top: 30px; font-size: 13px; color: #555; }
        .actions { margin-bottom: 24px; display: flex; justify-content: flex-end; gap: 12px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 8px; text-decoration: none; color: white; font-weight: 600; }
        .btn-print { background: #0f7bff; }
        .btn-back { background: #6b7280; }
        @media print {
            .actions { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="actions">
            <a href="index.php" class="btn btn-back">&larr; Kembali</a>
            <button onclick="window.print();" class="btn btn-print">Cetak</button>
        </div>

        <div class="header">
            <h1>Slip Peminjaman Buku</h1>
            <p>Perpustakaan LIB-APP</p>
            <p>Tanggal Cetak: <?= date('d/m/Y H:i:s') ?></p>
        </div>

        <div class="info-box">
            <table>
                <tr>
                    <th>No. Peminjaman</th>
                    <td><?= htmlspecialchars($data['id_peminjaman']) ?></td>
                </tr>
                <tr>
                    <th>Nama Peminjam</th>
                    <td><?= htmlspecialchars($data['nama']) ?></td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td><?= htmlspecialchars($data['nim']) ?></td>
                </tr>
                <tr>
                    <th>Judul Buku</th>
                    <td><?= htmlspecialchars($data['judul']) ?></td>
                </tr>
                <tr>
                    <th>Pengarang</th>
                    <td><?= htmlspecialchars($data['pengarang']) ?></td>
                </tr>
                <tr>
                    <th>Penerbit</th>
                    <td><?= htmlspecialchars($data['penerbit']) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Peminjaman</th>
                    <td><?= date('d/m/Y', strtotime($data['tgl_peminjaman'])) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Kembali Rencana</th>
                    <td><?= date('d/m/Y', strtotime($data['tgl_kembali_rencana'])) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Kembali Aktual</th>
                    <td><?= !empty($data['tgl_kembali_aktual']) ? date('d/m/Y', strtotime($data['tgl_kembali_aktual'])) : '-' ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><?= ucfirst($data['status']) ?></td>
                </tr>
            </table>
        </div>

        <div class="summary">
            <div class="summary-item">
                <h3>Detail Transaksi</h3>
                <p>Status peminjaman: <strong><?= ucfirst($data['status']) ?></strong></p>
                <p>Durasi pinjam: <strong><?= $data['status'] === 'dikembalikan' && !empty($data['tgl_kembali_aktual']) ? floor((strtotime($data['tgl_kembali_aktual']) - strtotime($data['tgl_peminjaman'])) / 86400) . ' hari' : '-' ?></strong></p>
            </div>
            <div class="summary-item">
                <h3>Catatan</h3>
                <p>Silakan simpan slip ini sebagai bukti peminjaman.</p>
            </div>
        </div>

        <p class="note">Dicetak melalui sistem manajemen perpustakaan LIB-APP.</p>
    </div>
</body>
</html>
