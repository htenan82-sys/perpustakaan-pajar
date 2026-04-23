<?php
include __DIR__ . '/../koneksi.php';

// DISABLE FOREIGN KEY CHECKS
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

// DROP TABLES
echo "<h2>Membersihkan Database</h2>";
mysqli_query($conn, "DROP TABLE IF EXISTS detail_peminjaman");
mysqli_query($conn, "DROP TABLE IF EXISTS peminjaman");
mysqli_query($conn, "DROP TABLE IF EXISTS buku");
mysqli_query($conn, "DROP TABLE IF EXISTS anggota");
mysqli_query($conn, "DROP TABLE IF EXISTS kategori");
mysqli_query($conn, "DROP TABLE IF EXISTS user");

// ENABLE FOREIGN KEY CHECKS
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");

echo "✓ Tables dihapus<br><br>";

// CREATE USER TABLE
echo "<h2>Membuat Tabel USER</h2>";
$sql = "CREATE TABLE user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "✓ Tabel user berhasil dibuat<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

// CREATE KATEGORI TABLE
echo "<h2>Membuat Tabel KATEGORI</h2>";
$sql = "CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE
)";
if (mysqli_query($conn, $sql)) {
    echo "✓ Tabel kategori berhasil dibuat<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

// CREATE BUKU TABLE
echo "<h2>Membuat Tabel BUKU</h2>";
$sql = "CREATE TABLE `buku` (
    `id_buku` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `judul` VARCHAR(255),
    `pengarang` VARCHAR(255),
    `penerbit` VARCHAR(255),
    `tahun_terbit` INT,
    `isbn` VARCHAR(20),
    `kategori` VARCHAR(100),
    `stok` INT,
    `lokasi` VARCHAR(100)
)";
if (mysqli_query($conn, $sql)) {
    echo "✓ Tabel buku berhasil dibuat<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

// CREATE ANGGOTA TABLE
echo "<h2>Membuat Tabel ANGGOTA</h2>";
$sql = "CREATE TABLE anggota (
    id_anggota INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    no_telp VARCHAR(15),
    alamat TEXT,
    tgl_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
)";
if (mysqli_query($conn, $sql)) {
    echo "✓ Tabel anggota berhasil dibuat<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

// CREATE PEMINJAMAN TABLE
echo "<h2>Membuat Tabel PEMINJAMAN</h2>";
$sql = "CREATE TABLE peminjaman (
    id_peminjaman INT PRIMARY KEY AUTO_INCREMENT,
    id_buku INT NOT NULL,
    id_anggota INT NOT NULL,
    tgl_peminjaman DATE NOT NULL,
    tgl_kembali_rencana DATE NOT NULL,
    tgl_kembali_aktual DATE,
    denda INT DEFAULT 0,
    status ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam'
)";
if (mysqli_query($conn, $sql)) {
    echo "✓ Tabel peminjaman berhasil dibuat<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

// INSERT DATA KATEGORI
echo "<hr><h2>Menambahkan Data KATEGORI</h2>";
$kategori = ['Fiksi', 'Non-Fiksi', 'Referensi', 'Teknologi', 'Pendidikan', 'Bisnis'];
foreach ($kategori as $kat) {
    $sql = "INSERT INTO kategori (nama_kategori) VALUES ('$kat')";
    if (mysqli_query($conn, $sql)) {
        echo "✓ Kategori: $kat<br>";
    }
}

// INSERT DATA BUKU
echo "<hr><h2>Menambahkan Data BUKU</h2>";
$buku_data = [
    ['Laskar Pelangi', 'Andrea Hirata', 'Bentang', 2005, '978-9793-062-09-7', 'Fiksi', 5],
    ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, '978-6-02-39-4', 'Non-Fiksi', 3],
    ['Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '978-0-13-235088-4', 'Teknologi', 4],
    ['Atomic Habits', 'James Clear', 'Avery', 2018, '978-0-73-521929-8', 'Pendidikan', 6],
    ['Start with Why', 'Simon Sinek', 'Penguin', 2009, '978-1-59-139191-4', 'Bisnis', 2]
];

foreach ($buku_data as $buku) {
    [$judul, $pengarang, $penerbit, $tahun, $isbn, $kategori, $stok] = $buku;
    $sql = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, isbn, kategori, stok, lokasi) 
            VALUES ('$judul', '$pengarang', '$penerbit', $tahun, '$isbn', '$kategori', $stok, 'Rak-A1')";
    if (mysqli_query($conn, $sql)) {
        echo "✓ Buku: $judul<br>";
    }
}

// INSERT DATA ANGGOTA
echo "<hr><h2>Menambahkan Data ANGGOTA</h2>";
$anggota_data = [
    ['2021001', 'Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 1'],
    ['2021002', 'Siti Nurhaliza', 'siti@email.com', '082345678901', 'Jl. Ahmad Yani No. 2'],
    ['2021003', 'Ahmad Wijaya', 'ahmad@email.com', '083456789012', 'Jl. Sudirman No. 3'],
    ['2021004', 'Dewi Lestari', 'dewi@email.com', '084567890123', 'Jl. Gatot Subroto No. 4'],
    ['2021005', 'Roni Pratama', 'roni@email.com', '085678901234', 'Jl. Diponegoro No. 5']
];

foreach ($anggota_data as $anggota) {
    [$nim, $nama, $email, $telp, $alamat] = $anggota;
    $sql = "INSERT INTO anggota (nim, nama, email, no_telp, alamat) 
            VALUES ('$nim', '$nama', '$email', '$telp', '$alamat')";
    if (mysqli_query($conn, $sql)) {
        echo "✓ Anggota: $nama<br>";
    }
}

// INSERT DATA PEMINJAMAN
echo "<hr><h2>Menambahkan Data PEMINJAMAN</h2>";
$peminjaman_data = [
    [1, 1, '2024-01-10', '2024-01-17'],
    [2, 2, '2024-01-12', '2024-01-19'],
    [3, 3, '2024-01-15', '2024-01-22']
];

foreach ($peminjaman_data as $pem) {
    [$id_buku, $id_anggota, $tgl_pinjam, $tgl_kembali] = $pem;
    $sql = "INSERT INTO peminjaman (id_buku, id_anggota, tgl_peminjaman, tgl_kembali_rencana) 
            VALUES ($id_buku, $id_anggota, '$tgl_pinjam', '$tgl_kembali')";
    if (mysqli_query($conn, $sql)) {
        echo "✓ Peminjaman ditambahkan<br>";
    }
}

echo "<hr><h2 style='color:green'>✓ Setup Database Selesai!</h2>";
echo "<p><a href='../index.php'>← Kembali ke Dashboard</a></p>";

mysqli_close($conn);
?>
