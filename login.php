<?php
require_once 'config.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Cek user di database
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_phone'] = $user['phone'];
            
            // Redirect berdasarkan role
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-heartbeat text-white text-2xl"></i>
                </div>
            </div>
            
            <h1 class="text-2xl font-bold text-center mb-2">Masuk ke Akun Anda</h1>
            <p class="text-gray-600 text-center mb-8">Selamat datang kembali di Sehat Lansia</p>
            
            <!-- Error Message -->
            <?php if($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-red-700"><?php echo $error; ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="">
                <div class="space-y-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="nama@contoh.com">
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label class="block text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="Masukkan password">
                    </div>
                </div>
                
                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between mt-6 mb-8">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" 
                               class="h-4 w-4 text-blue-600 rounded focus:ring-blue-500">
                        <label for="remember" class="ml-2 text-gray-700">Ingat saya</label>
                    </div>
                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">
                        Lupa password?
                    </a>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-bold transition-colors duration-300 mb-6">
                    Masuk
                </button>
                
                <!-- Register Link -->
                <div class="text-center">
                    <span class="text-gray-600">Belum punya akun? </span>
                    <a href="register.php" class="text-blue-600 hover:text-blue-800 font-medium">
                        Daftar di sini
                    </a>
                </div>
            </form>
        
        <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="index.php" class="text-gray-600 hover:text-blue-600">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke beranda
            </a>
        </div>
    </div>

    <script>
        // Demo account quick fill
        document.addEventListener('DOMContentLoaded', function() {
            const demoButtons = document.createElement('div');
            demoButtons.className = 'flex justify-center space-x-2 mb-4';
            
            demoButtons.innerHTML = `
                <button type="button" onclick="fillDemo('pasien')" 
                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-sm">
                    Pasien Demo
                </button>
                <button type="button" onclick="fillDemo('dokter')" 
                        class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm">
                    Dokter Demo
                </button>
                <button type="button" onclick="fillDemo('admin')" 
                        class="px-3 py-1 bg-purple-100 text-purple-700 rounded text-sm">
                    Admin Demo
                </button>
            `;
            
            document.querySelector('form').prepend(demoButtons);
        });
        
        function fillDemo(role) {
            const accounts = {
                'pasien': { email: 'budi@example.com', password: 'password123' },
                'dokter': { email: 'dokter@example.com', password: 'password123' },
                'admin': { email: 'admin@example.com', password: 'password123' }
            };
            
            document.querySelector('input[name="email"]').value = accounts[role].email;
            document.querySelector('input[name="password"]').value = accounts[role].password;
            
            // Show notification
            alert(`Login sebagai ${role === 'pasien' ? 'Pasien (Budi)' : role === 'dokter' ? 'Dokter (dr. Tachul)' : 'Admin'}\n\nEmail: ${accounts[role].email}\nPassword: ${accounts[role].password}`);
        }
    </script>
</body>
</html>