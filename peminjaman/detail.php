<?php include '../koneksi.php'; 

$id = $_GET['id'];

$data = mysqli_query($conn, "
    SELECT buku.judul 
    FROM detail_peminjaman
    JOIN buku ON detail_peminjaman.buku_id = buku.id
    WHERE peminjaman_id='$id'
");

echo "<h3>Detail Buku</h3>";

while ($d = mysqli_fetch_array($data)) {
    echo $d['judul'] . "<br>";
}
?>