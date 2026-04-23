<?php include '../koneksi.php'; ?>

<h2>Pinjam Buku</h2>

<form method="POST">
    Pilih Anggota:
    <select name="anggota_id">
        <?php
        $anggota = mysqli_query($conn, "SELECT * FROM anggota");
        while ($a = mysqli_fetch_array($anggota)) {
            echo "<option value='$a[id]'>$a[nama]</option>";
        }
        ?>
    </select><br>

    Pilih Buku:
    <select name="buku_id">
        <?php
        $buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
        while ($b = mysqli_fetch_array($buku)) {
            echo "<option value='$b[id]'>$b[judul] (Stok: $b[stok])</option>";
        }
        ?>
    </select><br>

    <button name="pinjam">Pinjam</button>
</form>

<?php
if (isset($_POST['pinjam'])) {

    // simpan ke peminjaman
    mysqli_query($conn, "INSERT INTO peminjaman 
    (anggota_id, tanggal_pinjam, status)
    VALUES ('$_POST[anggota_id]', NOW(), 'dipinjam')");

    $peminjaman_id = mysqli_insert_id($conn);

    // simpan detail
    mysqli_query($conn, "INSERT INTO detail_peminjaman 
    (peminjaman_id, buku_id, jumlah)
    VALUES ('$peminjaman_id', '$_POST[buku_id]', 1)");

    // kurangi stok
    mysqli_query($conn, "UPDATE buku SET stok = stok - 1 
    WHERE id='$_POST[buku_id]'");

    header("Location: index.php");
}
?>