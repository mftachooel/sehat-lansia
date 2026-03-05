<?php
// fix_database_simple.php
// JALANKAN FILE INI PERTAMA KALI di browser
// Contoh: http://localhost/sehat-lansia/fix_database_simple.php

echo "<h1>🔄 Memperbaiki Database Sehat Lansia</h1>";

// Koneksi ke MySQL
$conn = mysqli_connect('localhost', 'root', '');

if (!$conn) {
    die("❌ Gagal koneksi ke MySQL: " . mysqli_connect_error());
}
echo "✅ Koneksi MySQL berhasil<br>";

// Buat database jika belum ada
$database = 'db_kesehatan_lansia';
$sql = "CREATE DATABASE IF NOT EXISTS $database 
        CHARACTER SET utf8mb4 
        COLLATE utf8mb4_unicode_ci";

if (mysqli_query($conn, $sql)) {
    echo "✅ Database '$database' berhasil dibuat/ada<br>";
} else {
    echo "❌ Gagal membuat database: " . mysqli_error($conn) . "<br>";
    exit();
}

// Gunakan database
mysqli_select_db($conn, $database);

echo "✅ Menggunakan database '$database'<br><hr>";

// ====================== BUAT TABEL ======================

// 1. Tabel USERS (tanpa foreign key dulu)
$sql = "DROP TABLE IF EXISTS users";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE users (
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

if (mysqli_query($conn, $sql)) {
    echo "✅ Tabel 'users' berhasil dibuat<br>";
} else {
    echo "❌ Gagal membuat tabel users: " . mysqli_error($conn) . "<br>";
}

// 2. Tabel HEALTH_RECORDS
$sql = "DROP TABLE IF EXISTS health_records";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE health_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    blood_pressure VARCHAR(20),
    blood_sugar DECIMAL(5,2),
    heart_rate INT,
    weight DECIMAL(5,2),
    temperature DECIMAL(4,1),
    cholesterol_total DECIMAL(5,2),
    cholesterol_ldl DECIMAL(5,2),
    cholesterol_hdl DECIMAL(5,2),
    notes TEXT,
    record_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "✅ Tabel 'health_records' berhasil dibuat<br>";
} else {
    echo "❌ Gagal membuat tabel health_records: " . mysqli_error($conn) . "<br>";
}

// 3. Tabel APPOINTMENTS
$sql = "DROP TABLE IF EXISTS appointments";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT,
    doctor_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100),
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    duration INT DEFAULT 30,
    status ENUM('pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show') DEFAULT 'pending',
    reason TEXT NOT NULL,
    symptoms TEXT,
    diagnosis TEXT,
    prescription TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "✅ Tabel 'appointments' berhasil dibuat<br>";
} else {
    echo "❌ Gagal membuat tabel appointments: " . mysqli_error($conn) . "<br>";
}

// 4. Tabel MEDICATIONS
$sql = "DROP TABLE IF EXISTS medications";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE medications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    medicine_name VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    frequency VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    time_of_day ENUM('pagi', 'siang', 'sore', 'malam', 'sebelum_makan', 'setelah_makan') DEFAULT 'pagi',
    instructions TEXT,
    prescribed_by VARCHAR(100),
    status ENUM('active', 'completed', 'stopped', 'expired') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "✅ Tabel 'medications' berhasil dibuat<br>";
} else {
    echo "❌ Gagal membuat tabel medications: " . mysqli_error($conn) . "<br>";
}

// 5. Tabel NOTIFICATIONS
$sql = "DROP TABLE IF EXISTS notifications";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('appointment', 'medication', 'health', 'system', 'reminder') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    related_id INT,
    related_type VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "✅ Tabel 'notifications' berhasil dibuat<br>";
} else {
    echo "❌ Gagal membuat tabel notifications: " . mysqli_error($conn) . "<br>";
}

echo "<hr>";

// ====================== TAMBAH DATA DUMMY ======================

echo "<h2>📥 Menambahkan Data Dummy</h2>";

// Password untuk semua user: password123
$hashed_password = password_hash('password123', PASSWORD_DEFAULT);

// 1. Tambah users
$users = [
    "('Budi Santoso', 'budi@example.com', '$hashed_password', '1955-06-15', 68, '081234567890', 'Jl. Melati No. 123, Jakarta', 'O+', 'Tidak ada', '081388899900', 'pasien', NULL, 1)",
    "('Siti Rahayu', 'siti@example.com', '$hashed_password', '1960-03-25', 63, '081987654321', 'Jl. Anggrek No. 45, Bandung', 'A+', 'Penicillin', '081577788899', 'pasien', NULL, 1)",
    "('Dr. Ahmad Wijaya', 'dokter@example.com', '$hashed_password', '1975-08-12', 48, '081511122233', 'Rumah Sakit Umum Jakarta', 'B+', NULL, '081600011122', 'dokter', NULL, 1)",
    "('Dr. Maya Sari', 'maya@example.com', '$hashed_password', '1980-11-30', 43, '081522233344', 'Puskesmas Sejahtera', 'AB+', NULL, '081633344455', 'dokter', NULL, 1)",
    "('Admin System', 'admin@example.com', '$hashed_password', '1990-01-01', 33, '081500000000', 'Admin Office', 'O-', NULL, '081699988877', 'admin', NULL, 1)"
];

foreach ($users as $user_data) {
    $sql = "INSERT IGNORE INTO users (name, email, password, birth_date, age, phone, address, blood_type, allergies, emergency_contact, role, profile_image, is_active) 
            VALUES $user_data";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ User berhasil ditambahkan<br>";
    } else {
        echo "❌ Gagal menambah user: " . mysqli_error($conn) . "<br>";
    }
}

// 2. Tambah health records
$health_records = [
    "(1, '120/80', 110.5, 72, 65.5, 36.5, 180.2, 100.5, 60.3, 'Kondisi stabil', CURDATE())",
    "(1, '118/78', 108.3, 70, 65.2, 36.6, 178.5, 98.7, 62.1, 'Perbaikan', DATE_SUB(CURDATE(), INTERVAL 7 DAY))",
    "(2, '135/85', 125.0, 75, 58.0, 36.4, 190.0, 110.0, 55.0, 'Perlu monitoring', CURDATE())"
];

foreach ($health_records as $record) {
    $sql = "INSERT IGNORE INTO health_records (user_id, blood_pressure, blood_sugar, heart_rate, weight, temperature, cholesterol_total, cholesterol_ldl, cholesterol_hdl, notes, record_date) 
            VALUES $record";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ Data kesehatan berhasil ditambahkan<br>";
    } else {
        echo "❌ Gagal menambah data kesehatan: " . mysqli_error($conn) . "<br>";
    }
}

// 3. Tambah appointments
$appointments = [
    "(1, 3, 'Dr. Ahmad Wijaya', 'Dokter Umum', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', 30, 'confirmed', 'Kontrol tekanan darah rutin', 'Pusing ringan, lemas', NULL, NULL, 'Bawa hasil lab terakhir')",
    "(1, 4, 'Dr. Maya Sari', 'Spesialis Jantung', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '14:30:00', 45, 'pending', 'Konsultasi jantung', 'Nyeri dada sesekali', NULL, NULL, 'Persiapan EKG')",
    "(2, 3, 'Dr. Ahmad Wijaya', 'Dokter Umum', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', 30, 'confirmed', 'Kontrol diabetes', 'Pandangan kabur, sering haus', 'Diabetes tipe 2', 'Metformin 500mg 2x sehari', 'Pantau gula darah')"
];

foreach ($appointments as $appointment) {
    $sql = "INSERT IGNORE INTO appointments (user_id, doctor_id, doctor_name, specialization, appointment_date, appointment_time, duration, status, reason, symptoms, diagnosis, prescription, notes) 
            VALUES $appointment";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ Janji temu berhasil ditambahkan<br>";
    } else {
        echo "❌ Gagal menambah janji temu: " . mysqli_error($conn) . "<br>";
    }
}

// 4. Tambah medications
$medications = [
    "(1, 'Metformin 500mg', '1 tablet', '2x sehari', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'setelah_makan', 'Minum setelah makan pagi dan malam', 'Dr. Ahmad Wijaya', 'active')",
    "(1, 'Lisinopril 10mg', '1 tablet', '1x sehari', DATE_SUB(CURDATE(), INTERVAL 15 DAY), DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'pagi', 'Minum di pagi hari sebelum makan', 'Dr. Maya Sari', 'active')",
    "(2, 'Glibenclamide 5mg', '1/2 tablet', '2x sehari', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'sebelum_makan', '30 menit sebelum makan', 'Dr. Ahmad Wijaya', 'active')"
];

foreach ($medications as $medication) {
    $sql = "INSERT IGNORE INTO medications (user_id, medicine_name, dosage, frequency, start_date, end_date, time_of_day, instructions, prescribed_by, status) 
            VALUES $medication";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ Pengobatan berhasil ditambahkan<br>";
    } else {
        echo "❌ Gagal menambah pengobatan: " . mysqli_error($conn) . "<br>";
    }
}

// 5. Tambah notifications
$notifications = [
    "(1, 'Selamat Datang!', 'Selamat datang di Sehat Lansia. Mari mulai perjalanan kesehatan Anda.', 'system', 0, NULL, NULL)",
    "(1, 'Pengingat Janji Temu', 'Anda memiliki janji temu besok pukul 10:00 dengan Dr. Ahmad Wijaya', 'appointment', 0, 1, 'appointment')",
    "(1, 'Pengingat Minum Obat', 'Jangan lupa minum Metformin setelah makan pagi', 'medication', 0, 1, 'medication')",
    "(2, 'Selamat Datang!', 'Selamat datang di Sehat Lansia. Mari mulai perjalanan kesehatan Anda.', 'system', 0, NULL, NULL)"
];

foreach ($notifications as $notification) {
    $sql = "INSERT IGNORE INTO notifications (user_id, title, message, type, is_read, related_id, related_type) 
            VALUES $notification";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ Notifikasi berhasil ditambahkan<br>";
    } else {
        echo "❌ Gagal menambah notifikasi: " . mysqli_error($conn) . "<br>";
    }
}

// ====================== TAMBAH FOREIGN KEY (OPTIONAL) ======================

echo "<hr><h2>🔗 Menambahkan Foreign Key Constraints</h2>";

// Hanya tambah foreign key jika sudah yakin data ada
$foreign_keys = [
    "ALTER TABLE health_records ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE",
    "ALTER TABLE appointments ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE",
    "ALTER TABLE medications ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE",
    "ALTER TABLE notifications ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE"
];

foreach ($foreign_keys as $fk) {
    if (mysqli_query($conn, $fk)) {
        echo "✅ Foreign key berhasil ditambahkan<br>";
    } else {
        echo "⚠ Foreign key gagal: " . mysqli_error($conn) . "<br>";
    }
}

// ====================== CEK DATA ======================

echo "<hr><h2>📊 Cek Data yang Tersedia</h2>";

$tables = ['users', 'health_records', 'appointments', 'medications', 'notifications'];

foreach ($tables as $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        echo "📋 $table: " . $row['total'] . " data<br>";
    }
}

echo "<hr>";

// ====================== SELESAI ======================

mysqli_close($conn);

echo "<div style='background-color: #d1fae5; padding: 20px; border-radius: 10px; margin-top: 20px;'>";
echo "<h2 style='color: #065f46;'>🎉 SETUP DATABASE SELESAI!</h2>";
echo "<p style='color: #065f46;'>Database berhasil dibuat dengan semua tabel dan data dummy.</p>";
echo "<br>";
echo "<h3 style='color: #065f46;'>📋 AKUN DEMO YANG TERSEDIA:</h3>";
echo "<ul style='color: #065f46;'>";
echo "<li><strong>👨‍🦳 Pasien 1:</strong> budi@example.com / password123</li>";
echo "<li><strong>👩‍🦳 Pasien 2:</strong> siti@example.com / password123</li>";
echo "<li><strong>👨‍⚕️ Dokter 1:</strong> dokter@example.com / password123</li>";
echo "<li><strong>👩‍⚕️ Dokter 2:</strong> maya@example.com / password123</li>";
echo "<li><strong>👨‍💼 Admin:</strong> admin@example.com / password123</li>";
echo "</ul>";
echo "<br>";
echo "<div style='display: flex; gap: 10px;'>";
echo "<a href='index.php' style='background-color: #10b981; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;'>🏠 Ke Halaman Utama</a>";
echo "<a href='login.php' style='background-color: #3b82f6; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;'>🔐 Login Sekarang</a>";
echo "<a href='register.php' style='background-color: #8b5cf6; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;'>📝 Daftar Akun Baru</a>";
echo "</div>";
echo "</div>";
?>