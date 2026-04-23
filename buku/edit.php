<?php 
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Buku</h2>

<form method="POST">
    Judul: <input type="text" name="judul" value="<?= $d['judul'] ?>"><br>
    Penulis: <input type="text" name="penulis" value="<?= $d['penulis'] ?>"><br>
    Stok: <input type="number" name="stok" value="<?= $d['stok'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE buku SET
        judul='$_POST[judul]',
        penulis='$_POST[penulis]',
        stok='$_POST[stok]'
        WHERE id='$id'");

    header("Location: index.php");
}
?>
<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$d = mysqli_fetch_array($data);

include '../layout/header.php';
?>

<h2 class="text-2xl font-bold mb-4">Edit Buku</h2>

<form method="POST" class="bg-white p-6 rounded shadow w-1/2">
    <input name="judul" value="<?= $d['judul'] ?>" class="w-full p-2 border mb-3">
    <input name="penulis" value="<?= $d['penulis'] ?>" class="w-full p-2 border mb-3">
    <input name="stok" type="number" value="<?= $d['stok'] ?>" class="w-full p-2 border mb-3">

    <button name="update" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE buku SET
        judul='$_POST[judul]',
        penulis='$_POST[penulis]',
        stok='$_POST[stok]'
        WHERE id='$id'");

    header("Location: index.php");
}
?>

<?php include '../layout/footer.php'; ?>