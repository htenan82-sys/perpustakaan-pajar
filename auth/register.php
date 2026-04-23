<?php
session_start();
include '../koneksi.php';

// Kalau sudah login, redirect ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi input
    if (empty($username)) {
        $error = "Username tidak boleh kosong!";
    } elseif (empty($password)) {
        $error = "Password tidak boleh kosong!";
    } elseif (empty($confirm_password)) {
        $error = "Konfirmasi password tidak boleh kosong!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak sesuai!";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } else {
        // Cek apakah username sudah terdaftar
        $check_user = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
        
        if (mysqli_num_rows($check_user) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert user baru dengan role 'user'
            $query = "INSERT INTO user (username, password, role) VALUES ('$username', '$hashed_password', 'user')";

            if (mysqli_query($conn, $query)) {
                $success = "Registrasi berhasil! Silakan login dengan akun Anda.";
                // Clear form
                $_POST = [];
            } else {
                $error = "Terjadi kesalahan saat registrasi: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Perpustakaan</title>
    <link rel="icon" href="../assets/image/logo.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gradient-to-r from-indigo-600 to-blue-600 flex items-center justify-center min-h-screen py-12 px-4">

    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-700 mb-2">📚 Perpustakaan LIB-APP</h1>
            <h2 class="text-xl font-semibold text-gray-700">Daftar Akun Baru</h2>
        </div>

        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-lg mb-6 flex items-center gap-2">
                <i class="fas fa-check-circle text-lg"></i>
                <div>
                    <p class="font-semibold">Registrasi Berhasil!</p>
                    <p class="text-sm"><?= $success ?></p>
                </div>
            </div>
            <a href="login.php" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg text-center font-semibold transition block">
                <i class="fas fa-sign-in-alt mr-2"></i> Ke Halaman Login
            </a>
        <?php else: ?>

            <!-- Error Message -->
            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-lg"></i>
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>

            <!-- Form Register -->
            <form method="POST" class="space-y-5">

                <!-- Username -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2"></i> Username
                    </label>
                    <input type="text" name="username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" 
                           placeholder="Minimal 3 karakter" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                    <p class="text-xs text-gray-500 mt-1">Username harus unik dan minimal 3 karakter</p>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i> Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" 
                               placeholder="Minimal 6 karakter" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        <button type="button" onclick="togglePassword('password')" 
                                class="absolute right-4 top-3.5 text-gray-500 hover:text-gray-700 transition">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Password minimal 6 karakter</p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock-open mr-2"></i> Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input type="password" name="confirm_password" id="confirm_password" 
                               placeholder="Ulangi password Anda" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition">
                        <button type="button" onclick="togglePassword('confirm_password')" 
                                class="absolute right-4 top-3.5 text-gray-500 hover:text-gray-700 transition">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" name="register" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2 mt-6">
                    <i class="fas fa-user-plus"></i> Daftar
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

            <!-- Login Link -->
            <p class="text-center text-gray-600">
                Sudah memiliki akun?
                <a href="login.php" class="text-indigo-600 hover:text-indigo-700 font-semibold transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> Login Di Sini
                </a>
            </p>

        <?php endif; ?>

    </div>

    <!-- Script untuk toggle password visibility -->
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const isPassword = field.type === 'password';
            field.type = isPassword ? 'text' : 'password';
            
            // Ubah icon
            const button = event.target.closest('button');
            const icon = button.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>

</body>
</html>