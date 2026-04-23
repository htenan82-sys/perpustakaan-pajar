<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<?php include 'layout/header.php'; ?>
<?php include 'koneksi.php'; ?>

<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-3 gap-6">

<?php
$buku = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM buku"));
$anggota = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM anggota"));
$pinjam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM peminjaman"));
?>

<div class="bg-white p-5 rounded shadow">
    <h2 class="text-lg">Total Buku</h2>
    <p class="text-3xl font-bold"><?= $buku['total'] ?></p>
</div>

<div class="bg-white p-5 rounded shadow">
    <h2 class="text-lg">Anggota</h2>
    <p class="text-3xl font-bold"><?= $anggota['total'] ?></p>
</div>

<div class="bg-white p-5 rounded shadow">
    <h2 class="text-lg">Peminjaman</h2>
    <p class="text-3xl font-bold"><?= $pinjam['total'] ?></p>
</div>

</div>

<?php include 'layout/footer.php'; ?>
