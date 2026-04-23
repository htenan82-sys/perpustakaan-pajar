<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $judul   = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun   = $_POST['tahun'];

    $insert = mysqli_query($conn, "INSERT INTO buku (judul, penulis, tahun_terbit) VALUES ('$judul', '$penulis', '$tahun')");

    if ($insert) {
        header("Location: buku.php");
    } else {
        echo "Gagal menambah data.";
    }
}
?>

<form method="POST">
    <input type="text" name="judul" placeholder="Judul Buku" required><br>
    <input type="text" name="penulis" placeholder="Penulis" required><br>
    <input type="number" name="tahun" placeholder="Tahun Terbit"><br>
    <button type="submit" name="submit">Simpan</button>
</form>