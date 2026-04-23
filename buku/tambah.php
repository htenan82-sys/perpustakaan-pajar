<?php include '../koneksi.php'; ?>

<h2>Tambah Buku</h2>

<form method="POST">
    Judul: <input type="text" name="judul"><br>
    Penulis: <input type="text" name="penulis"><br>
    Stok: <input type="number" name="stok"><br>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO buku 
        (judul, penulis, stok) 
        VALUES ('$_POST[judul]', '$_POST[penulis]', '$_POST[stok]')");

    header("Location: index.php");
}
?>
<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';
?>

<h2 class="text-2xl font-bold mb-4">Tambah Buku</h2>

<form method="POST" class="bg-white p-6 rounded shadow w-1/2">
    <input name="judul" placeholder="Judul" class="w-full p-2 border mb-3" required>
    <input name="penulis" placeholder="Penulis" class="w-full p-2 border mb-3" required>
    <input name="stok" type="number" placeholder="Stok" class="w-full p-2 border mb-3" required>

    <button name="simpan" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO buku (judul, penulis, stok) 
    VALUES ('$_POST[judul]', '$_POST[penulis]', '$_POST[stok]')");

    header("Location: index.php");
}
?>

<?php include '../layout/footer.php'; ?>