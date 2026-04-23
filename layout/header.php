<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan</title>
   <link href="/perpustakaan/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="flex">
    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white min-h-screen p-5">
        <h2 class="text-2xl font-bold mb-6">📚 Perpus</h2>
        <ul class="space-y-3">
            <li><a href="/perpustakaan/index.php" class="block hover:bg-blue-700 p-2 rounded">Dashboard</a></li>
            <li><a href="/perpustakaan/buku/index.php" class="block hover:bg-blue-700 p-2 rounded">Buku</a></li>
            <li><a href="/perpustakaan/anggota/index.php" class="block hover:bg-blue-700 p-2 rounded">Anggota</a></li>
            <li><a href="/perpustakaan/kategori/index.php" class="block hover:bg-blue-700 p-2 rounded">Kategori</a></li>
            <li><a href="/perpustakaan/peminjaman/index.php" class="block hover:bg-blue-700 p-2 rounded">Peminjaman</a></li>
            <li><a href="/perpustakaan/user/index.php" class="block hover:bg-blue-700 p-2 rounded">User</a></li>
            <li><a href="/perpustakaan/auth/logout.php" class="block bg-red-500 p-2 rounded text-center mt-5">Logout</a></li>
        </ul>
    </div>

    <!-- Content -->
    <div class="flex-1 p-6">
        <ul class="space-y-3">

<li><a href="/perpustakaan/index.php">Dashboard</a></li>

<li><a href="/perpustakaan/buku/index.php">Buku</a></li>
<li><a href="/perpustakaan/anggota/index.php">Anggota</a></li>
<li><a href="/perpustakaan/peminjaman/index.php">Peminjaman</a></li>

<?php if ($_SESSION['role'] == 'admin') { ?>
<li><a href="/perpustakaan/kategori/index.php">Kategori</a></li>
<li><a href="/perpustakaan/user/index.php">User</a></li>
<?php } ?>

<li><a href="/perpustakaan/auth/logout.php">Logout</a></li>

</ul>
<a href="/perpustakaan/buku/index.php">Buku</a>