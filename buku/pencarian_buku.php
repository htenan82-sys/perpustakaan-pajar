<form method="GET">
    Cari Buku: <input name="cari">
    <button>Cari</button>
</form>

<?php
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

$data = mysqli_query($conn, "
    SELECT * FROM buku 
    WHERE judul LIKE '%$cari%'
");
?>