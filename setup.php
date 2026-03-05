<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .success { color: #10b981; font-weight: bold; }
        .error { color: #ef4444; font-weight: bold; }
        .warning { color: #f59e0b; font-weight: bold; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">🔧 Setup Database Sehat Lansia</h1>
        
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <?php
            // Koneksi MySQL
            $host = 'localhost';
            $username = 'root';
            $password = '';
            
            $conn = mysqli_connect($host, $username, $password);
            
            if (!$conn) {
                echo "<p class='error'>❌ Koneksi MySQL gagal: " . mysqli_connect_error() . "</p>";
                exit();
            }
            echo "<p class='success'>✅ Koneksi MySQL berhasil</p>";
            
            // Buat database
            $database = 'db_sehat_lansia';
            $sql = "CREATE DATABASE IF NOT EXISTS $database 
                    CHARACTER SET utf8mb4 
                    COLLATE utf8mb4_unicode_ci";
            
            if (mysqli_query($conn, $sql)) {
                echo "<p class='success'>✅ Database '$database' berhasil dibuat</p>";
            } else {
                echo "<p class='error'>❌ Gagal membuat database: " . mysqli_error($conn) . "</p>";
            }
            
            // Pilih database
            mysqli_select_db($conn, $database);
            
            // ========== BUAT TABEL ==========
            
            // 1. Tabel Users
            $sql_users = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                birth_date DATE NOT NULL,
                age INT,
                phone VARCHAR(20),
                address TEXT,
                blood_type VARCHAR(5),
                allergies TEXT,
                emergency_contact VARCHAR(20),
                role ENUM('pasien', 'dokter', 'admin') DEFAULT 'pasien',
                profile_image VARCHAR(255),
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if (mysqli_query($conn, $sql_users)) {
                echo "<p class='success'>✅ Tabel 'users' berhasil dibuat</p>";
            }
            
            // 2. Tabel Products (Obat-obatan)
            $sql_products = "CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(200) NOT NULL,
                description TEXT,
                category ENUM('obat_keras', 'obat_bebas', 'vitamin', 'herbal', 'alat_kesehatan') DEFAULT 'obat_bebas',
                price DECIMAL(10,2) NOT NULL,
                discount_price DECIMAL(10,2),
                stock INT DEFAULT 0,
                image VARCHAR(255),
                dosage VARCHAR(100),
                side_effects TEXT,
                indications TEXT,
                contraindications TEXT,
                is_prescription BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if (mysqli_query($conn, $sql_products)) {
                echo "<p class='success'>✅ Tabel 'products' berhasil dibuat</p>";
            }
            
            // 3. Tabel Health Records
            $sql_health = "CREATE TABLE IF NOT EXISTS health_records (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                blood_pressure VARCHAR(20),
                blood_sugar DECIMAL(5,2),
                heart_rate INT,
                weight DECIMAL(5,2),
                temperature DECIMAL(4,1),
                notes TEXT,
                record_date DATE NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if (mysqli_query($conn, $sql_health)) {
                echo "<p class='success'>✅ Tabel 'health_records' berhasil dibuat</p>";
            }
            
            // 4. Tabel Appointments
            $sql_appointments = "CREATE TABLE IF NOT EXISTS appointments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                doctor_name VARCHAR(100),
                doctor_phone VARCHAR(20),
                appointment_date DATE,
                appointment_time TIME,
                status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
                reason TEXT,
                symptoms TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if (mysqli_query($conn, $sql_appointments)) {
                echo "<p class='success'>✅ Tabel 'appointments' berhasil dibuat</p>";
            }
            
            // 5. Tabel Medications
            $sql_medications = "CREATE TABLE IF NOT EXISTS medications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                medicine_name VARCHAR(100),
                dosage VARCHAR(50),
                frequency VARCHAR(50),
                start_date DATE,
                end_date DATE,
                instructions TEXT,
                prescribed_by VARCHAR(100),
                status ENUM('active', 'completed', 'stopped') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if (mysqli_query($conn, $sql_medications)) {
                echo "<p class='success'>✅ Tabel 'medications' berhasil dibuat</p>";
            }
            
            // 6. Tabel Orders (Pemesanan Obat)
            $sql_orders = "CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                order_number VARCHAR(50) UNIQUE,
                total_amount DECIMAL(10,2),
                status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
                payment_method VARCHAR(50),
                shipping_address TEXT,
                notes TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            
            if (mysqli_query($conn, $sql_orders)) {
                echo "<p class='success'>✅ Tabel 'orders' berhasil dibuat</p>";
            }
            
            // ========== TAMBAH DATA DUMMY ==========
            
            echo "<h3 class='text-xl font-bold mt-8 mb-4'>📥 Menambahkan Data Demo...</h3>";
            
            // Password untuk semua user: password123
            $hashed_password = password_hash('password123', PASSWORD_DEFAULT);
            
            // Users dummy
            $users_data = [
                "('Budi Santoso', 'budi@example.com', '$hashed_password', '1955-06-15', 68, '081234567890', 'Jl. Melati No. 123, Jakarta', 'O+', 'Tidak ada', '081388899900', 'pasien', NULL, TRUE)",
                "('Siti Rahayu', 'siti@example.com', '$hashed_password', '1960-03-25', 63, '081987654321', 'Jl. Anggrek No. 45, Bandung', 'A+', 'Penicillin', '081577788899', 'pasien', NULL, TRUE)",
                "('dr. Tachul', 'dokter@example.com', '$hashed_password', '1975-08-12', 48, '081216717725', 'Rumah Sakit Umum Jakarta', 'B+', NULL, '081600011122', 'dokter', NULL, TRUE)",
                "('Admin System', 'admin@example.com', '$hashed_password', '1990-01-01', 33, '081500000000', 'Admin Office', 'O-', NULL, '081699988877', 'admin', NULL, TRUE)"
            ];
            
            foreach ($users_data as $user) {
                $sql = "INSERT IGNORE INTO users (name, email, password, birth_date, age, phone, address, blood_type, allergies, emergency_contact, role, profile_image, is_active) VALUES $user";
                mysqli_query($conn, $sql);
            }
            echo "<p class='success'>✅ Data user demo berhasil ditambahkan</p>";
            
            // Products dummy (Obat-obatan)
            $products_data = [
                // Obat Bebas
                "('Paracetamol 500mg', 'Obat penurun panas dan pereda nyeri', 'obat_bebas', 15000, 12000, 100, 'paracetamol.jpg', '1 tablet 3-4x sehari', 'Mual, gangguan lambung', 'Demam, sakit kepala, nyeri', 'Alergi paracetamol', FALSE, TRUE)",
                "('Ibuprofen 400mg', 'Anti inflamasi non steroid', 'obat_bebas', 20000, 18000, 80, 'ibuprofen.jpg', '1 tablet 3x sehari', 'Gangguan pencernaan', 'Nyeri otot, radang sendi', 'Maag, gangguan ginjal', FALSE, TRUE)",
                "('CTM 4mg', 'Antihistamin alergi', 'obat_bebas', 8000, 7000, 120, 'ctm.jpg', '1 tablet 2-3x sehari', 'Mengantuk, mulut kering', 'Alergi, biduran', 'Glaukoma, prostat', FALSE, TRUE)",
                
                // Vitamin
                "('Vitamin C 500mg', 'Suplemen daya tahan tubuh', 'vitamin', 25000, 20000, 150, 'vitamin_c.jpg', '1 tablet sehari', 'Diare jika berlebihan', 'Meningkatkan imunitas', 'Tidak ada', FALSE, TRUE)",
                "('Vitamin D3 1000 IU', 'Untuk kesehatan tulang', 'vitamin', 30000, 25000, 90, 'vitamin_d.jpg', '1 kapsul sehari', 'Mual ringan', 'Kekurangan vitamin D', 'Hiperkalsemia', FALSE, TRUE)",
                "('Zinc 50mg', 'Mineral untuk imunitas', 'vitamin', 18000, 15000, 110, 'zinc.jpg', '1 tablet sehari', 'Sakit perut', 'Meningkatkan sistem imun', 'Tidak ada', FALSE, TRUE)",
                
                // Obat Herbal
                "('Jahe Merah Kapsul', 'Herbal untuk mual dan kembung', 'herbal', 35000, 30000, 70, 'jahe.jpg', '2 kapsul 2x sehari', 'Tidak ada', 'Mual, kembung, masuk angin', 'Tidak ada', FALSE, TRUE)",
                "('Temu Lawak', 'Herbal untuk kesehatan hati', 'herbal', 28000, 25000, 85, 'temulawak.jpg', '1 kapsul 2x sehari', 'Tidak ada', 'Gangguan pencernaan', 'Tidak ada', FALSE, TRUE)",
                
                // Obat Keras (Butuh Resep)
                "('Amoxicillin 500mg', 'Antibiotik spektrum luas', 'obat_keras', 45000, NULL, 60, 'amoxicillin.jpg', '1 tablet 3x sehari', 'Diare, ruam kulit', 'Infeksi bakteri', 'Alergi penisilin', TRUE, TRUE)",
                "('Lisinopril 10mg', 'Obat tekanan darah tinggi', 'obat_keras', 55000, 50000, 50, 'lisinopril.jpg', '1 tablet sehari', 'Batuk kering, pusing', 'Hipertensi', 'Hamil, gangguan ginjal', TRUE, TRUE)",
                "('Metformin 500mg', 'Obat diabetes tipe 2', 'obat_keras', 40000, 35000, 75, 'metformin.jpg', '1 tablet 2x sehari', 'Mual, diare', 'Diabetes mellitus', 'Gagal ginjal', TRUE, TRUE)",
                
                // Alat Kesehatan
                "('Tensimeter Digital', 'Alat ukur tekanan darah', 'alat_kesehatan', 250000, 220000, 30, 'tensimeter.jpg', '-', '-', 'Monitor tekanan darah', '-', FALSE, TRUE)",
                "('Glukometer', 'Alat cek gula darah', 'alat_kesehatan', 350000, 320000, 25, 'glukometer.jpg', '-', '-', 'Monitor gula darah', '-', FALSE, TRUE)",
                "('Thermometer Digital', 'Termometer badan digital', 'alat_kesehatan', 80000, 70000, 40, 'thermometer.jpg', '-', '-', 'Ukur suhu tubuh', '-', FALSE, TRUE)",
                "('Oximeter', 'Alat ukur saturasi oksigen', 'alat_kesehatan', 180000, 160000, 35, 'oximeter.jpg', '-', '-', 'Monitor SpO2 dan denyut nadi', '-', FALSE, TRUE)"
            ];
            
            foreach ($products_data as $product) {
                $sql = "INSERT IGNORE INTO products (name, description, category, price, discount_price, stock, image, dosage, side_effects, indications, contraindications, is_prescription, is_active) VALUES $product";
                mysqli_query($conn, $sql);
            }
            echo "<p class='success'>✅ Data produk obat berhasil ditambahkan (15 produk)</p>";
            
            // Health records dummy
            $health_data = [
                "(1, '120/80', 110.5, 72, 65.5, 36.5, 'Kondisi stabil', CURDATE())",
                "(2, '135/85', 125.0, 75, 58.0, 36.4, 'Perlu monitoring', CURDATE())"
            ];
            
            foreach ($health_data as $record) {
                $sql = "INSERT IGNORE INTO health_records (user_id, blood_pressure, blood_sugar, heart_rate, weight, temperature, notes, record_date) VALUES $record";
                mysqli_query($conn, $sql);
            }
            
            // Medications dummy
            $meds_data = [
                "(1, 'Paracetamol 500mg', '1 tablet', '3x sehari', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Setelah makan', 'dr. Tachul', 'active')",
                "(1, 'Vitamin C 500mg', '1 tablet', '1x sehari', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Pagi hari', 'dr. Tachul', 'active')",
                "(2, 'Metformin 500mg', '1 tablet', '2x sehari', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Setelah makan', 'dr. Tachul', 'active')"
            ];
            
            foreach ($meds_data as $med) {
                $sql = "INSERT IGNORE INTO medications (user_id, medicine_name, dosage, frequency, start_date, end_date, instructions, prescribed_by, status) VALUES $med";
                mysqli_query($conn, $sql);
            }
            
            mysqli_close($conn);
            ?>
        </div>
        
        <div class="bg-green-50 border border-green-200 rounded-xl p-8">
            <h2 class="text-2xl font-bold text-green-800 mb-6">🎉 Setup Berhasil!</h2>
            
            <div class="mb-8">
                <h3 class="font-bold text-lg mb-4">📋 Akun Demo yang Tersedia:</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-bold text-green-700">👨‍🦳 Pasien 1</h4>
                        <p><strong>Email:</strong> budi@example.com</p>
                        <p><strong>Password:</strong> password123</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-bold text-green-700">👩‍🦳 Pasien 2</h4>
                        <p><strong>Email:</strong> siti@example.com</p>
                        <p><strong>Password:</strong> password123</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-bold text-green-700">👨‍⚕️ Dokter</h4>
                        <p><strong>Email:</strong> dokter@example.com</p>
                        <p><strong>Password:</strong> password123</p>
                        <p><strong>WhatsApp:</strong> 081216717725</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-bold text-green-700">👨‍💼 Admin</h4>
                        <p><strong>Email:</strong> admin@example.com</p>
                        <p><strong>Password:</strong> password123</p>
                    </div>
                </div>
            </div>
            
            <div class="mb-8">
                <h3 class="font-bold text-lg mb-4">💊 Produk Obat yang Tersedia (15 produk):</h3>
                <ul class="list-disc pl-5 text-green-700">
                    <li>Paracetamol, Ibuprofen, CTM (Obat Bebas)</li>
                    <li>Vitamin C, Vitamin D3, Zinc (Vitamin)</li>
                    <li>Jahe Merah, Temu Lawak (Herbal)</li>
                    <li>Amoxicillin, Lisinopril, Metformin (Obat Keras)</li>
                    <li>Tensimeter, Glukometer, Thermometer, Oximeter (Alat Kesehatan)</li>
                </ul>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="index.php" 
                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium text-center">
                    🏠 Ke Halaman Utama
                </a>
                <a href="login.php" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium text-center">
                    🔐 Login Sekarang
                </a>
                <a href="products.php" 
                   class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium text-center">
                    💊 Lihat Produk Obat
                </a>
            </div>
        </div>
    </div>
</body>
</html>