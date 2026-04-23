<?php
include __DIR__ . '/../koneksi.php';

// DROP TABLES (untuk clean start)
$drop_queries = [
    "SET FOREIGN_KEY_CHECKS=0",
    "DROP TABLE IF EXISTS peminjaman",
    "DROP TABLE IF EXISTS buku",
    "DROP TABLE IF EXISTS anggota",
    "DROP TABLE IF EXISTS kategori",
    "SET FOREIGN_KEY_CHECKS=1"
];

echo "<h2>Drop Existing Tables</h2>";
foreach ($drop_queries as $query) {
    if (mysqli_query($conn, $query)) {
        echo "✓ Table dropped<br>";
    }
}

// 1. CREATE TABLE KATEGORI
$sql_kategori = "CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE
)";

// 2. CREATE TABLE BUKU
$sql_buku = "CREATE TABLE buku (
    id_buku INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    pengarang VARCHAR(255),
    penerbit VARCHAR(255),
    tahun_terbit INT,
    isbn VARCHAR(20),
    kategori VARCHAR(100),
    stok INT DEFAULT 0,
    lokasi VARCHAR(100),
    cover_image VARCHAR(255) DEFAULT NULL,
    file_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// 3. CREATE TABLE ANGGOTA
$sql_anggota = "CREATE TABLE anggota (
    id_anggota INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    no_telp VARCHAR(15),
    alamat TEXT,
    tgl_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
)";

// 4. CREATE TABLE PEMINJAMAN
$sql_peminjaman = "CREATE TABLE peminjaman (
    id_peminjaman INT PRIMARY KEY AUTO_INCREMENT,
    id_buku INT NOT NULL,
    id_anggota INT NOT NULL,
    tgl_peminjaman DATE NOT NULL,
    tgl_kembali_rencana DATE NOT NULL,
    tgl_kembali_aktual DATE,
    denda INT DEFAULT 0,
    status ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam',
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku),
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota)
)";

// Jalankan queries
$queries = [
    'kategori' => $sql_kategori,
    'buku' => $sql_buku,
    'anggota' => $sql_anggota,
    'peminjaman' => $sql_peminjaman
];

echo "<h2>Create Tables</h2>";
foreach ($queries as $table => $query) {
    if (mysqli_query($conn, $query)) {
        echo "✓ Tabel <strong>$table</strong> berhasil dibuat!<br>";
    } else {
        echo "✗ Error pada tabel $table: " . mysqli_error($conn) . "<br>";
    }
}

// INSERT KATEGORI SAMPLE
$kategori_data = [
    'Fiksi',
    'Non-Fiksi',
    'Referensi',
    'Teknologi',
    'Pendidikan',
    'Bisnis'
];

echo "<hr><h3>Insert Kategori Sample:</h3>";
foreach ($kategori_data as $kat) {
    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$kat')";
    if (mysqli_query($conn, $query)) {
        echo "✓ Kategori <strong>$kat</strong> ditambahkan<br>";
    }
}

// INSERT BUKU SAMPLE
echo "<hr><h3>Insert Buku Sample:</h3>";
$buku_data = [
    ['Laskar Pelangi', 'Andrea Hirata', 'Bentang', 2005, '978-9793-062-09-7', 'Fiksi', 5],
    ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, '978-6-02-39-4', 'Non-Fiksi', 3],
    ['Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '978-0-13-235088-4', 'Teknologi', 4],
    ['Atomic Habits', 'James Clear', 'Avery', 2018, '978-0-73-521929-8', 'Pendidikan', 6],
    ['Start with Why', 'Simon Sinek', 'Penguin', 2009, '978-1-59-139191-4', 'Bisnis', 2]
];

foreach ($buku_data as $buku) {
    [$judul, $pengarang, $penerbit, $tahun, $isbn, $kategori, $stok] = $buku;
    $query = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, isbn, kategori, stok, lokasi) 
              VALUES ('$judul', '$pengarang', '$penerbit', $tahun, '$isbn', '$kategori', $stok, 'Rak-A1')";
    if (mysqli_query($conn, $query)) {
        echo "✓ Buku <strong>$judul</strong> ditambahkan<br>";
    }
}

// INSERT ANGGOTA SAMPLE
echo "<hr><h3>Insert Anggota Sample:</h3>";
$anggota_data = [
    ['2021001', 'Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 1'],
    ['2021002', 'Siti Nurhaliza', 'siti@email.com', '082345678901', 'Jl. Ahmad Yani No. 2'],
    ['2021003', 'Ahmad Wijaya', 'ahmad@email.com', '083456789012', 'Jl. Sudirman No. 3'],
    ['2021004', 'Dewi Lestari', 'dewi@email.com', '084567890123', 'Jl. Gatot Subroto No. 4'],
    ['2021005', 'Roni Pratama', 'roni@email.com', '085678901234', 'Jl. Diponegoro No. 5']
];

foreach ($anggota_data as $anggota) {
    [$nim, $nama, $email, $telp, $alamat] = $anggota;
    $query = "INSERT INTO anggota (nim, nama, email, no_telp, alamat) 
              VALUES ('$nim', '$nama', '$email', '$telp', '$alamat')";
    if (mysqli_query($conn, $query)) {
        echo "✓ Anggota <strong>$nama</strong> ditambahkan<br>";
    }
}

// INSERT PEMINJAMAN SAMPLE
echo "<hr><h3>Insert Peminjaman Sample:</h3>";
$peminjaman_data = [
    [1, 1, '2024-01-10', '2024-01-17'],
    [2, 2, '2024-01-12', '2024-01-19'],
    [3, 3, '2024-01-15', '2024-01-22']
];

foreach ($peminjaman_data as $pem) {
    [$id_buku, $id_anggota, $tgl_pinjam, $tgl_kembali] = $pem;
    $query = "INSERT INTO peminjaman (id_buku, id_anggota, tgl_peminjaman, tgl_kembali_rencana) 
              VALUES ($id_buku, $id_anggota, '$tgl_pinjam', '$tgl_kembali')";
    if (mysqli_query($conn, $query)) {
        echo "✓ Peminjaman ditambahkan<br>";
    }
}

echo "<hr><h3>✓ Setup Database Selesai!</h3>";
echo "<p><a href='../index.php'>← Kembali ke Dashboard</a></p>";

mysqli_close($conn);
?>
