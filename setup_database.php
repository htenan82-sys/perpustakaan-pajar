<?php
include 'koneksi.php';

// Disable foreign key checks temporarily
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");

echo "Creating database tables...\n\n";

// 1. Create user table
$user_table = "CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin', 'user') DEFAULT 'user',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $user_table)) {
    echo "✓ Table 'user' created/verified\n";
} else {
    echo "✗ Error creating 'user' table: " . mysqli_error($conn) . "\n";
}

// 2. Create kategori table
$kategori_table = "CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $kategori_table)) {
    echo "✓ Table 'kategori' created/verified\n";
} else {
    echo "✗ Error creating 'kategori' table: " . mysqli_error($conn) . "\n";
}

// 3. Create anggota table
$anggota_table = "CREATE TABLE IF NOT EXISTS `anggota` (
  `id_anggota` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL UNIQUE,
  `nama` varchar(255) NOT NULL,
  `alamat` text,
  `no_telp` varchar(15),
  `email` varchar(100),
  `tgl_daftar` timestamp DEFAULT CURRENT_TIMESTAMP,
  `status` enum('aktif', 'nonaktif') DEFAULT 'aktif',
  PRIMARY KEY (`id_anggota`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $anggota_table)) {
    echo "✓ Table 'anggota' created/verified\n";
} else {
    echo "✗ Error creating 'anggota' table: " . mysqli_error($conn) . "\n";
}

// 4. Create buku table
$buku_table = "CREATE TABLE IF NOT EXISTS `buku` (
  `id_buku` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `tahun_terbit` int(4),
  `isbn` varchar(20),
  `kategori` varchar(100),
  `stok` int(11) NOT NULL DEFAULT 0,
  `lokasi` varchar(100),
  `tgl_input` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_buku`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $buku_table)) {
    echo "✓ Table 'buku' created/verified\n";
} else {
    echo "✗ Error creating 'buku' table: " . mysqli_error($conn) . "\n";
}

// 5. Create peminjaman table
$peminjaman_table = "CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id_peminjaman` int(11) NOT NULL AUTO_INCREMENT,
  `id_buku` int(11) NOT NULL,
  `id_anggota` int(11) NOT NULL,
  `tgl_peminjaman` date NOT NULL,
  `tgl_kembali_rencana` date,
  `tgl_kembali` date,
  `status` enum('dipinjam', 'dikembalikan', 'hilang') DEFAULT 'dipinjam',
  PRIMARY KEY (`id_peminjaman`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $peminjaman_table)) {
    echo "✓ Table 'peminjaman' created/verified\n";
} else {
    echo "✗ Error creating 'peminjaman' table: " . mysqli_error($conn) . "\n";
}

// Re-enable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");

echo "\n--- Inserting Sample Data ---\n\n";

// Check if admin exists
$admin_check = mysqli_query($conn, "SELECT * FROM user WHERE username='admin'");
if (mysqli_num_rows($admin_check) == 0) {
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $insert_admin = "INSERT INTO user (username, password, role) VALUES ('admin', '$admin_password', 'admin')";
    if (mysqli_query($conn, $insert_admin)) {
        echo "✓ Admin user created (username: admin, password: admin123)\n";
    }
}

// Check if user exists
$user_check = mysqli_query($conn, "SELECT * FROM user WHERE username='user'");
if (mysqli_num_rows($user_check) == 0) {
    $user_password = password_hash('user123', PASSWORD_DEFAULT);
    $insert_user = "INSERT INTO user (username, password, role) VALUES ('user', '$user_password', 'user')";
    if (mysqli_query($conn, $insert_user)) {
        echo "✓ Regular user created (username: user, password: user123)\n";
    }
}

// Check if sample anggota exists
$anggota_check = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='user'");
if (mysqli_num_rows($anggota_check) == 0) {
    $insert_anggota = "INSERT INTO anggota (nim, nama, alamat, no_telp, email, status) 
                      VALUES ('user', 'User Biasa', 'Jl. Contoh No. 1', '081234567890', 'user@example.com', 'aktif')";
    if (mysqli_query($conn, $insert_anggota)) {
        echo "✓ Sample anggota created\n";
    }
}

// Check if sample books exist
$buku_check = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku");
$buku_count = mysqli_fetch_assoc($buku_check)['total'];

if ($buku_count == 0) {
    $books = array(
        array('judul' => 'Pemrograman PHP', 'pengarang' => 'Budhi Irawan', 'penerbit' => 'Elex Media', 'tahun' => 2020, 'isbn' => '978-602-02-1234-5', 'kategori' => 'Pemrograman', 'stok' => 3),
        array('judul' => 'Belajar MySQL', 'pengarang' => 'Yayan Sopyan', 'penerbit' => 'Penerbit IT', 'tahun' => 2021, 'isbn' => '978-602-02-5678-9', 'kategori' => 'Database', 'stok' => 2),
        array('judul' => 'Web Development Modern', 'pengarang' => 'Rinaldy Munir', 'penerbit' => 'Informatika', 'tahun' => 2022, 'isbn' => '978-602-02-9999-1', 'kategori' => 'Web', 'stok' => 4),
        array('judul' => 'JavaScript Dasar', 'pengarang' => 'Adi Nugroho', 'penerbit' => 'Penerbit Teknik', 'tahun' => 2021, 'isbn' => '978-602-02-2222-3', 'kategori' => 'Pemrograman', 'stok' => 5),
        array('judul' => 'CSS3 dan Bootstrap', 'pengarang' => 'Bambang Hariyanto', 'penerbit' => 'Elex Media', 'tahun' => 2020, 'isbn' => '978-602-02-3333-4', 'kategori' => 'Web', 'stok' => 2),
    );

    foreach ($books as $book) {
        $insert_buku = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, isbn, kategori, stok, lokasi) 
                       VALUES ('{$book['judul']}', '{$book['pengarang']}', '{$book['penerbit']}', {$book['tahun']}, '{$book['isbn']}', '{$book['kategori']}', {$book['stok']}, 'Rak A')";
        if (mysqli_query($conn, $insert_buku)) {
            echo "✓ Book added: {$book['judul']}\n";
        }
    }
}

echo "\n✅ Database setup completed successfully!\n";
echo "\nAccess the application at: http://localhost/perpustakaan/\n";
echo "Login dengan:\n";
echo "  Admin - Username: admin, Password: admin123\n";
echo "  User  - Username: user, Password: user123\n";

mysqli_close($conn);
?>