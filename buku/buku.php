<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku - LIB-APP</title>
    </head>
<body>
    <h2>Manajemen Data Buku</h2>
    <a href="tambah_buku.php">+ Tambah Buku Baru</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['judul']; ?></td>
            <td><?= $data['penulis']; ?></td>
            <td><?= $data['penerbit']; ?></td>
            <td><?= $data['tahun_terbit']; ?></td>
            <td><?= $data['stok']; ?></td>
            <td>
                <a href="edit_buku.php?id=<?= $data['id_buku']; ?>">Edit</a> |
                <a href="hapus_buku.php?id=<?= $data['id_buku']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>