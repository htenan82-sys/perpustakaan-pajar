<?php
session_start();
include '../koneksi.php';

// kalau sudah login, redirect ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // ambil data user berdasarkan username
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    // cek password bcrypt
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect berdasarkan role
        if ($user['role'] == 'admin') {
            header("Location: ../index.php");
        } else {
            header("Location: ../user/index.php");
        }
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Perpustakaan</title>
<link rel="icon" href="../assets/image/logo.png" type="image/x-icon">
<script src="https://cdn.tailwindcss.com"></script>
<!-- <link rel="icon" href="../assets/1.png"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gradient-to-r from-indigo-600 to-blue-600 flex items-center justify-center min-h-screen px-4">

<div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">

    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-indigo-700 mb-2">📚 Perpustakaan LIB-APP</h1>
        <h2 class="text-xl font-semibold text-gray-700">Masuk ke Akun Anda</h2>
    </div>

    <!-- ERROR -->
    <?php if ($error) { ?>
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-6 flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-lg"></i>
            <p><?= $error ?></p>
        </div>
    <?php } ?>

    <form method="POST" class="space-y-5">

        <!-- Username -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-user mr-2"></i> Username
            </label>
            <input type="text" name="username" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                placeholder="Masukkan username Anda">
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                <i class="fas fa-lock mr-2"></i> Password
            </label>
            <div class="relative">
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
                    placeholder="Masukkan password Anda">
                
                <button type="button" onclick="togglePassword()" 
                    class="absolute right-4 top-3.5 text-gray-500 hover:text-gray-700 transition">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <!-- Button -->
        <button type="submit" name="login"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2 mt-6">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>

    </form>

    <!-- Divider -->
    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-white text-gray-500">atau</span>
        </div>
    </div>

    <!-- Register Link -->
    <p class="text-center text-gray-600">
        Belum memiliki akun?
        <a href="register.php" class="text-indigo-600 hover:text-indigo-700 font-semibold transition">
            <i class="fas fa-user-plus mr-1"></i> Daftar Di Sini
        </a>
    </p>

</div>

<!-- SCRIPT -->
<script>
function togglePassword() {
    const field = document.getElementById("password");
    const button = event.target.closest('button');
    const icon = button.querySelector('i');
    
    if (field.type === "password") {
        field.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

</body>
</html>