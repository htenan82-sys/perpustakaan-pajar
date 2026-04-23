<?php include '../koneksi.php'; ?>

<form method="POST">
    Nama Kategori:
    <input name="nama">
    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO kategori 
    VALUES ('','$_POST[nama]')");

    header("Location: index.php");
}
?>