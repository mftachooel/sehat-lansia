<?php
require_once 'config.php';
requireLogout();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $birth_date = sanitize($_POST['birth_date']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address'] ?? '');
    $blood_type = sanitize($_POST['blood_type'] ?? '');
    
    // Validasi
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Harap isi semua field yang diperlukan!";
    } elseif ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Cek apakah email sudah terdaftar
        $check = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check);
        
        if (mysqli_num_rows($result) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Hitung usia
            $age = calculateAge($birth_date);
            
            // Simpan ke database
            $sql = "INSERT INTO users (name, email, password, birth_date, age, phone, address, blood_type, role) 
                    VALUES ('$name', '$email', '$hashed_password', '$birth_date', '$age', '$phone', '$address', '$blood_type', 'pasien')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Pendaftaran berhasil! Silakan login.";
                // Reset form
                $_POST = array();
            } else {
                $error = "Gagal mendaftar: " . mysqli_error($conn);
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
    <title>Daftar Akun - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="md:flex">
                <!-- Left Side - Info -->
                <div class="md:w-1/2 bg-gradient-to-br from-blue-500 to-purple-600 text-white p-8">
                    <a href="index.php" class="inline-flex items-center text-white mb-8">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                    
                    <h2 class="text-2xl font-bold mb-6">Bergabung dengan Sehat Lansia</h2>
                    <div class="space-y-4 mb-8">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-3 text-green-300"></i>
                            <div>
                                <div class="font-bold">Gratis Pendaftaran</div>
                                <div class="text-sm text-blue-100">Tidak ada biaya pendaftaran</div>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-3 text-green-300"></i>
                            <div>
                                <div class="font-bold">Konsultasi Gratis Pertama</div>
                                <div class="text-sm text-blue-100">Dapatkan 1 konsultasi gratis dengan dokter</div>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-3 text-green-300"></i>
                            <div>
                                <div class="font-bold">Akses Penuh</div>
                                <div class="text-sm text-blue-100">Semua fitur kesehatan tersedia</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user-md text-blue-600"></i>
                            </div>
                            <div>
                                <div class="font-bold">dr. Tachul</div>
                                <div class="text-sm">081216717725 (WhatsApp)</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Form -->
                <div class="md:w-1/2 p-8">
                    <h1 class="text-2xl font-bold mb-2">Daftar Akun Baru</h1>
                    <p class="text-gray-600 mb-6">Isi data diri Anda dengan benar</p>
                    
                    <!-- Messages -->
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
                    
                    <?php if($success): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-green-700"><?php echo $success; ?></p>
                                <p class="mt-2">
                                    <a href="login.php" class="text-green-800 font-bold">Klik di sini untuk login →</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Registration Form -->
                    <form method="POST" action="">
                        <div class="space-y-4">
                            <!-- Nama -->
                            <div>
                                <label class="block text-gray-700 mb-2">Nama Lengkap *</label>
                                <input type="text" name="name" required 
                                       value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       placeholder="Masukkan nama lengkap">
                            </div>
                            
                            <!-- Email -->
                            <div>
                                <label class="block text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" required 
                                       value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       placeholder="nama@email.com">
                                <p class="text-xs text-gray-500 mt-1">Gunakan email asli Anda</p>
                            </div>
                            
                            <!-- Password -->
                            <div>
                                <label class="block text-gray-700 mb-2">Password *</label>
                                <input type="password" name="password" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       placeholder="Minimal 6 karakter">
                            </div>
                            
                            <!-- Confirm Password -->
                            <div>
                                <label class="block text-gray-700 mb-2">Konfirmasi Password *</label>
                                <input type="password" name="confirm_password" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       placeholder="Ulangi password">
                            </div>
                            
                            <!-- Tanggal Lahir -->
                            <div>
                                <label class="block text-gray-700 mb-2">Tanggal Lahir *</label>
                                <input type="date" name="birth_date" required 
                                       value="<?php echo isset($_POST['birth_date']) ? $_POST['birth_date'] : ''; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       id="birth_date">
                                <p class="text-xs text-gray-500 mt-1" id="age_display"></p>
                            </div>
                            
                            <!-- Phone -->
                            <div>
                                <label class="block text-gray-700 mb-2">Nomor WhatsApp *</label>
                                <input type="tel" name="phone" required 
                                       value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       placeholder="0812-3456-7890">
                            </div>
                            
                            <!-- Address -->
                            <div>
                                <label class="block text-gray-700 mb-2">Alamat</label>
                                <textarea name="address" rows="2"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                                       placeholder="Alamat lengkap untuk pengiriman obat"><?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?></textarea>
                            </div>
                            
                            <!-- Blood Type -->
                            <div>
                                <label class="block text-gray-700 mb-2">Golongan Darah</label>
                                <select name="blood_type" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                                    <option value="">Pilih golongan darah</option>
                                    <option value="A+" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'A+') ? 'selected' : ''; ?>>A+</option>
                                    <option value="A-" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                    <option value="B+" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                    <option value="B-" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                    <option value="AB+" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>
                                    <option value="AB-" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>
                                    <option value="O+" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'O+') ? 'selected' : ''; ?>>O+</option>
                                    <option value="O-" <?php echo (isset($_POST['blood_type']) && $_POST['blood_type'] == 'O-') ? 'selected' : ''; ?>>O-</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Terms -->
                        <div class="mt-6 mb-8">
                            <div class="flex items-start">
                                <input type="checkbox" id="terms" required 
                                       class="h-4 w-4 text-blue-600 rounded focus:ring-blue-500 mt-1">
                                <label for="terms" class="ml-2 text-gray-700 text-sm">
                                    Saya setuju dengan 
                                    <a href="terms.php" class="text-blue-600 hover:text-blue-800">Syarat & Ketentuan</a>
                                    dan 
                                    <a href="privacy.php" class="text-blue-600 hover:text-blue-800">Kebijakan Privasi</a>
                                    Sehat Lansia
                                </label>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-bold transition-colors duration-300 mb-6">
                            Daftar Sekarang
                        </button>
                        
                        <!-- Login Link -->
                        <div class="text-center">
                            <span class="text-gray-600">Sudah punya akun? </span>
                            <a href="login.php" class="text-blue-600 hover:text-blue-800 font-medium">
                                Login di sini
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <script>
        // Calculate age from birth date
        document.getElementById('birth_date').addEventListener('change', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            const age = Math.floor((today - birthDate) / (365.25 * 24 * 60 * 60 * 1000));
            
            const ageDisplay = document.getElementById('age_display');
            if (age >= 50) {
                ageDisplay.innerHTML = `<span class="text-green-600 font-bold">Usia: ${age} tahun ✓ Cocok untuk lansia</span>`;
            } else if (age >= 18) {
                ageDisplay.innerHTML = `<span class="text-blue-600">Usia: ${age} tahun (Dewasa)</span>`;
            } else {
                ageDisplay.innerHTML = `<span class="text-red-600">Usia: ${age} tahun (Harus didampingi orang tua)</span>`;
            }
        });
        
        // Set max/min date for birth date
        document.addEventListener('DOMContentLoaded', function() {
            const birthDateInput = document.getElementById('birth_date');
            const today = new Date();
            const maxDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
            const minDate = new Date(today.getFullYear() - 120, today.getMonth(), today.getDate());
            
            birthDateInput.max = maxDate.toISOString().split('T')[0];
            birthDateInput.min = minDate.toISOString().split('T')[0];
        });
    </script>
</body>
</html>