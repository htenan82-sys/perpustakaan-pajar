<?php
include '../koneksi.php';

$id = $_GET['id'];

// ambil detail buku
$data = mysqli_query($conn, "
    SELECT * FROM detail_peminjaman 
    WHERE peminjaman_id='$id'
");

while ($d = mysqli_fetch_array($data)) {
    // kembalikan stok
    mysqli_query($conn, "
        UPDATE buku 
        SET stok = stok + $d[jumlah]
        WHERE id='$d[buku_id]'
    ");
}

// update status
mysqli_query($conn, "
    UPDATE peminjaman 
    SET status='kembali', tanggal_kembali=NOW()
    WHERE id='$id'
");

header("Location: index.php");
?>
<kembali class="php">
    $tgl_pinjam = strtotime($data_pinjam['tanggal_pinjam']);
$tgl_kembali = time();

$hari = floor(($tgl_kembali - $tgl_pinjam) / (60*60*24));

$denda = 0;
if ($hari > 7) {
    $denda = ($hari - 7) * 1000;
}

echo "Denda: Rp " . $denda;