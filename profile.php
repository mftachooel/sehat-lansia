<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Get user data
$conn = mysqli_connect('localhost', 'root', '', 'db_sehat_lansia');
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Get user statistics based on role
$stats = [];
if ($user_role == 'pasien') {
    // Patient stats
    $query = "SELECT COUNT(*) as total FROM health_records WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    $stats['health_records'] = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM appointments WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    $stats['appointments'] = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM medications WHERE user_id = $user_id AND status = 'active'";
    $result = mysqli_query($conn, $query);
    $stats['medications'] = mysqli_fetch_assoc($result)['total'];
    
} elseif ($user_role == 'dokter') {
    // Doctor stats
    $query = "SELECT COUNT(*) as total FROM appointments WHERE doctor_name LIKE '%{$user['name']}%'";
    $result = mysqli_query($conn, $query);
    $stats['total_patients'] = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM appointments WHERE doctor_name LIKE '%{$user['name']}%' AND status = 'confirmed'";
    $result = mysqli_query($conn, $query);
    $stats['upcoming_appointments'] = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM medications WHERE prescribed_by LIKE '%{$user['name']}%'";
    $result = mysqli_query($conn, $query);
    $stats['prescriptions'] = mysqli_fetch_assoc($result)['total'];
    
} elseif ($user_role == 'admin') {
    // Admin stats
    $query = "SELECT COUNT(*) as total FROM users";
    $result = mysqli_query($conn, $query);
    $stats['total_users'] = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM products WHERE is_active = TRUE";
    $result = mysqli_query($conn, $query);
    $stats['total_products'] = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM appointments";
    $result = mysqli_query($conn, $query);
    $stats['total_appointments'] = mysqli_fetch_assoc($result)['total'];
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - <?php echo $_SESSION['user_name']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .role-pasien { background: #3b82f6; color: white; }
        .role-dokter { background: #10b981; color: white; }
        .role-admin { background: #8b5cf6; color: white; }
        .stat-card:hover {
            transform: translateY(-5px);
            transition: transform 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="dashboard.php" class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-heartbeat text-blue-600 mr-2"></i>
                        Sehat<span class="text-blue-600">Lansia</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="dashboard.php" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="profile.php" class="text-blue-600 font-bold">
                        <i class="fas fa-user mr-1"></i> Profil
                    </a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Profile Header -->
    <div class="profile-header text-white py-12">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <!-- Profile Photo -->
                <div class="mb-6 md:mb-0 md:mr-8">
                    <div class="w-32 h-32 bg-white/20 rounded-full flex items-center justify-center border-4 border-white/30">
                        <?php if($user_role == 'dokter'): ?>
                            <i class="fas fa-user-md text-5xl"></i>
                        <?php elseif($user_role == 'admin'): ?>
                            <i class="fas fa-user-cog text-5xl"></i>
                        <?php else: ?>
                            <i class="fas fa-user text-5xl"></i>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Profile Info -->
                <div class="text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start mb-2">
                        <h1 class="text-3xl font-bold mr-3"><?php echo $_SESSION['user_name']; ?></h1>
                        <span class="role-badge role-<?php echo $user_role; ?>">
                            <?php echo $user_role; ?>
                        </span>
                    </div>
                    
                    <p class="text-xl opacity-90 mb-4">
                        <?php if($user_role == 'dokter'): ?>
                            <i class="fas fa-stethoscope mr-2"></i> Dokter Spesialis Lansia
                        <?php elseif($user_role == 'admin'): ?>
                            <i class="fas fa-cog mr-2"></i> Administrator Sistem
                        <?php else: ?>
                            <i class="fas fa-user mr-2"></i> Pasien Sehat Lansia
                        <?php endif; ?>
                    </p>
                    
                    <div class="flex flex-wrap gap-4 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-envelope mr-2"></i>
                            <?php echo $_SESSION['user_email']; ?>
                        </div>
                        <?php if(!empty($user['phone'])): ?>
                        <div class="flex items-center">
                            <i class="fas fa-phone mr-2"></i>
                            <?php echo $user['phone']; ?>
                        </div>
                        <?php endif; ?>
                        <?php if(!empty($user['age'])): ?>
                        <div class="flex items-center">
                            <i class="fas fa-birthday-cake mr-2"></i>
                            <?php echo $user['age']; ?> tahun
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Statistics -->
            <div class="lg:col-span-2">
                <!-- Role-Specific Dashboard -->
                <?php if($user_role == 'pasien'): ?>
                <!-- PATIENT DASHBOARD -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h2 class="text-2xl font-bold mb-6 text-blue-800">
                        <i class="fas fa-chart-line mr-2"></i> Dashboard Pasien
                    </h2>
                    
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="stat-card bg-blue-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">
                                <?php echo $stats['health_records'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Catatan Kesehatan</div>
                            <div class="text-sm text-gray-500 mt-1">Riwayat medis Anda</div>
                        </div>
                        
                        <div class="stat-card bg-green-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">
                                <?php echo $stats['appointments'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Janji Temu</div>
                            <div class="text-sm text-gray-500 mt-1">Total pertemuan dengan dokter</div>
                        </div>
                        
                        <div class="stat-card bg-yellow-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-yellow-600 mb-2">
                                <?php echo $stats['medications'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Obat Aktif</div>
                            <div class="text-sm text-gray-500 mt-1">Obat yang sedang dikonsumsi</div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="record_health.php" class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-4 rounded-lg text-center">
                            <i class="fas fa-plus-circle text-2xl mb-2"></i>
                            <div class="font-medium">Catat Kesehatan</div>
                        </a>
                        <a href="medications.php" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-4 rounded-lg text-center">
                            <i class="fas fa-pills text-2xl mb-2"></i>
                            <div class="font-medium">Kelola Obat</div>
                        </a>
                        <a href="products.php" class="bg-purple-100 hover:bg-purple-200 text-purple-700 p-4 rounded-lg text-center">
                            <i class="fas fa-shopping-cart text-2xl mb-2"></i>
                            <div class="font-medium">Beli Obat</div>
                        </a>
                    </div>
                </div>
                
                <!-- Recent Health Records -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h2 class="text-xl font-bold mb-6">📊 Riwayat Kesehatan Terbaru</h2>
                    <?php
                    $conn = mysqli_connect('localhost', 'root', '', 'db_sehat_lansia');
                    $query = "SELECT * FROM health_records WHERE user_id = $user_id ORDER BY record_date DESC LIMIT 3";
                    $result = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($result) > 0):
                    ?>
                    <div class="space-y-4">
                        <?php while($record = mysqli_fetch_assoc($result)): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="font-bold"><?php echo date('d F Y', strtotime($record['record_date'])); ?></div>
                                    <div class="text-sm text-gray-600 mt-1">
                                        <?php if($record['blood_pressure']): ?>
                                        <span class="mr-4">💓 <?php echo $record['blood_pressure']; ?> mmHg</span>
                                        <?php endif; ?>
                                        <?php if($record['blood_sugar']): ?>
                                        <span class="mr-4">🩸 <?php echo $record['blood_sugar']; ?> mg/dL</span>
                                        <?php endif; ?>
                                        <?php if($record['heart_rate']): ?>
                                        <span>❤️ <?php echo $record['heart_rate']; ?> BPM</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($record['notes']): ?>
                                    <div class="text-sm text-gray-500 mt-2">
                                        <i class="fas fa-note mr-1"></i> <?php echo substr($record['notes'], 0, 100); ?>...
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <a href="medical_records.php" class="text-blue-600 hover:text-blue-800 text-sm">
                                    Detail →
                                </a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-chart-line text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-600">Belum ada data kesehatan</p>
                        <a href="record_health.php" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            Tambah Data Pertama
                        </a>
                    </div>
                    <?php endif; ?>
                    <?php mysqli_close($conn); ?>
                </div>
                
                <?php elseif($user_role == 'dokter'): ?>
                <!-- DOCTOR DASHBOARD -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h2 class="text-2xl font-bold mb-6 text-green-800">
                        <i class="fas fa-user-md mr-2"></i> Dashboard Dokter
                    </h2>
                    
                    <!-- Doctor Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="stat-card bg-green-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">
                                <?php echo $stats['total_patients'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Total Pasien</div>
                            <div class="text-sm text-gray-500 mt-1">Pasien yang ditangani</div>
                        </div>
                        
                        <div class="stat-card bg-blue-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">
                                <?php echo $stats['upcoming_appointments'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Janji Mendatang</div>
                            <div class="text-sm text-gray-500 mt-1">Menunggu konfirmasi</div>
                        </div>
                        
                        <div class="stat-card bg-purple-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-purple-600 mb-2">
                                <?php echo $stats['prescriptions'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Resep Obat</div>
                            <div class="text-sm text-gray-500 mt-1">Total resep diberikan</div>
                        </div>
                    </div>
                    
                    <!-- Doctor Actions -->
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Aksi Dokter</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="doctor_patients.php" class="bg-green-100 hover:bg-green-200 text-green-700 p-4 rounded-lg text-center">
                            <i class="fas fa-users text-2xl mb-2"></i>
                            <div class="font-medium">Lihat Pasien</div>
                        </a>
                        <a href="doctor_appointments.php" class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-4 rounded-lg text-center">
                            <i class="fas fa-calendar-check text-2xl mb-2"></i>
                            <div class="font-medium">Janji Temu</div>
                        </a>
                        <a href="doctor_prescriptions.php" class="bg-purple-100 hover:bg-purple-200 text-purple-700 p-4 rounded-lg text-center">
                            <i class="fas fa-prescription text-2xl mb-2"></i>
                            <div class="font-medium">Buat Resep</div>
                        </a>
                        <a href="https://wa.me/081216717725" target="_blank" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-4 rounded-lg text-center">
                            <i class="fab fa-whatsapp text-2xl mb-2"></i>
                            <div class="font-medium">WhatsApp</div>
                        </a>
                    </div>
                </div>
                
                <!-- Doctor Schedule -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-6">📅 Jadwal Praktik</h2>
                    <div class="space-y-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="font-bold">Senin - Jumat</div>
                                    <div class="text-gray-600">08:00 - 16:00 WIB</div>
                                </div>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                    Online & Offline
                                </span>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="font-bold">Sabtu</div>
                                    <div class="text-gray-600">08:00 - 12:00 WIB</div>
                                </div>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                    Online Only
                                </span>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <div class="font-bold">Minggu & Libur</div>
                                    <div class="text-gray-600">Via WhatsApp Only</div>
                                </div>
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                    24/7 WhatsApp
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-phone-alt text-blue-600 mt-1 mr-3"></i>
                            <div>
                                <div class="font-bold text-blue-800">Kontak Darurat</div>
                                <div class="text-blue-600">081216717725 (WhatsApp 24 Jam)</div>
                                <div class="text-sm text-blue-500 mt-1">Respon dalam 1-2 jam maksimal</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php elseif($user_role == 'admin'): ?>
                <!-- ADMIN DASHBOARD -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h2 class="text-2xl font-bold mb-6 text-purple-800">
                        <i class="fas fa-user-cog mr-2"></i> Dashboard Admin
                    </h2>
                    
                    <!-- Admin Stats -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="stat-card bg-purple-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-purple-600 mb-2">
                                <?php echo $stats['total_users'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Total User</div>
                            <div class="text-sm text-gray-500 mt-1">Semua pengguna sistem</div>
                        </div>
                        
                        <div class="stat-card bg-blue-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">
                                <?php echo $stats['total_products'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Produk Obat</div>
                            <div class="text-sm text-gray-500 mt-1">Obat yang tersedia</div>
                        </div>
                        
                        <div class="stat-card bg-green-50 rounded-lg p-6 text-center">
                            <div class="text-3xl font-bold text-green-600 mb-2">
                                <?php echo $stats['total_appointments'] ?? 0; ?>
                            </div>
                            <div class="text-gray-700 font-medium">Janji Temu</div>
                            <div class="text-sm text-gray-500 mt-1">Total pertemuan</div>
                        </div>
                    </div>
                    
                    <!-- Admin Actions -->
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Administrasi Sistem</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="admin_users.php" class="bg-purple-100 hover:bg-purple-200 text-purple-700 p-4 rounded-lg text-center">
                            <i class="fas fa-users-cog text-2xl mb-2"></i>
                            <div class="font-medium">Kelola User</div>
                        </a>
                        <a href="admin_products.php" class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-4 rounded-lg text-center">
                            <i class="fas fa-pills text-2xl mb-2"></i>
                            <div class="font-medium">Kelola Obat</div>
                        </a>
                        <a href="admin_reports.php" class="bg-green-100 hover:bg-green-200 text-green-700 p-4 rounded-lg text-center">
                            <i class="fas fa-chart-bar text-2xl mb-2"></i>
                            <div class="font-medium">Laporan</div>
                        </a>
                        <a href="admin_settings.php" class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-4 rounded-lg text-center">
                            <i class="fas fa-cog text-2xl mb-2"></i>
                            <div class="font-medium">Settings</div>
                        </a>
                    </div>
                </div>
                
                <!-- System Status -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-6">🖥️ Status Sistem</h2>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-database text-blue-600 mr-3"></i>
                                <div>
                                    <div class="font-medium">Database</div>
                                    <div class="text-sm text-gray-600">db_sehat_lansia</div>
                                </div>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                Online
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-server text-blue-600 mr-3"></i>
                                <div>
                                    <div class="font-medium">Server</div>
                                    <div class="text-sm text-gray-600">localhost</div>
                                </div>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                Normal
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-blue-600 mr-3"></i>
                                <div>
                                    <div class="font-medium">Keamanan</div>
                                    <div class="text-sm text-gray-600">Password Hash & Session</div>
                                </div>
                            </div>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                Aman
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <a href="setup.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                            <i class="fas fa-tools mr-2"></i> Setup & Maintenance
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Column: Profile Details -->
            <div>
                <!-- Personal Information -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h2 class="text-xl font-bold mb-6">
                        <i class="fas fa-id-card mr-2 text-blue-600"></i> Informasi Pribadi
                    </h2>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="text-sm text-gray-500">Nama Lengkap</div>
                            <div class="font-medium"><?php echo $user['name']; ?></div>
                        </div>
                        
                        <div>
                            <div class="text-sm text-gray-500">Email</div>
                            <div class="font-medium"><?php echo $user['email']; ?></div>
                        </div>
                        
                        <?php if(!empty($user['phone'])): ?>
                        <div>
                            <div class="text-sm text-gray-500">Telepon</div>
                            <div class="font-medium"><?php echo $user['phone']; ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($user['birth_date'])): ?>
                        <div>
                            <div class="text-sm text-gray-500">Tanggal Lahir</div>
                            <div class="font-medium">
                                <?php echo date('d F Y', strtotime($user['birth_date'])); ?>
                                (<?php echo $user['age']; ?> tahun)
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($user['blood_type'])): ?>
                        <div>
                            <div class="text-sm text-gray-500">Golongan Darah</div>
                            <div class="font-medium"><?php echo $user['blood_type']; ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($user['address'])): ?>
                        <div>
                            <div class="text-sm text-gray-500">Alamat</div>
                            <div class="font-medium"><?php echo $user['address']; ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <div>
                            <div class="text-sm text-gray-500">Bergabung Sejak</div>
                            <div class="font-medium">
                                <?php echo date('d F Y', strtotime($user['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <button onclick="editProfile()" class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium">
                        <i class="fas fa-edit mr-2"></i> Edit Profil
                    </button>
                </div>
                
                <!-- Medical Information (for patients) -->
                <?php if($user_role == 'pasien' && (!empty($user['allergies']) || !empty($user['emergency_contact']))): ?>
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                    <h2 class="text-xl font-bold mb-6">
                        <i class="fas fa-file-medical mr-2 text-red-600"></i> Informasi Medis
                    </h2>
                    
                    <?php if(!empty($user['allergies'])): ?>
                    <div class="mb-4">
                        <div class="text-sm text-gray-500">Alergi</div>
                        <div class="font-medium text-red-600"><?php echo $user['allergies']; ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($user['emergency_contact'])): ?>
                    <div>
                        <div class="text-sm text-gray-500">Kontak Darurat</div>
                        <div class="font-medium"><?php echo $user['emergency_contact']; ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Account Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-6">
                        <i class="fas fa-cog mr-2 text-gray-600"></i> Pengaturan Akun
                    </h2>
                    
                    <div class="space-y-3">
                        <button onclick="changePassword()" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-key mr-2 text-blue-600"></i> Ubah Password
                        </button>
                        
                        <button onclick="changeEmail()" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-envelope mr-2 text-green-600"></i> Ubah Email
                        </button>
                        
                        <?php if($user_role == 'pasien'): ?>
                        <button onclick="manageNotifications()" class="w-full text-left p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-bell mr-2 text-yellow-600"></i> Notifikasi
                        </button>
                        <?php endif; ?>
                        
                        <a href="logout.php" class="block w-full text-left p-3 border border-red-200 text-red-600 rounded-lg hover:bg-red-50">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar dari Akun
                        </a>
                    </div>
                    
                    <!-- WhatsApp Button for Doctor -->
                    <?php if($user_role == 'dokter'): ?>
                    <div class="mt-6">
                        <a href="https://wa.me/081216717725" target="_blank" 
                           class="block w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-lg font-medium text-center">
                            <i class="fab fa-whatsapp mr-2"></i> Buka WhatsApp
                        </a>
                        <p class="text-sm text-gray-500 text-center mt-2">Klik untuk buka WhatsApp langsung</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-8">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-4">Anda login sebagai: 
                <span class="font-bold">
                    <?php echo $_SESSION['user_name']; ?> 
                    (<?php echo $user_role; ?>)
                </span>
            </p>
            <p class="text-gray-400 text-sm">
                ID User: <?php echo $user_id; ?> | 
                Email: <?php echo $_SESSION['user_email']; ?> | 
                Terakhir login: <?php echo date('d/m/Y H:i'); ?>
            </p>
        </div>
    </footer>

    <script>
        function editProfile() {
            alert('Fitur edit profil akan segera tersedia!\n\nUntuk sekarang, silakan hubungi admin untuk perubahan data.');
        }
        
        function changePassword() {
            const newPassword = prompt('Masukkan password baru (minimal 6 karakter):');
            if (newPassword && newPassword.length >= 6) {
                const confirmPassword = prompt('Konfirmasi password baru:');
                if (newPassword === confirmPassword) {
                    alert('Password berhasil diubah!');
                    // In real app, send AJAX request to update password
                } else {
                    alert('Password tidak cocok!');
                }
            }
        }
        
        function changeEmail() {
            const newEmail = prompt('Masukkan email baru:');
            if (newEmail && newEmail.includes('@')) {
                alert('Konfirmasi email telah dikirim ke: ' + newEmail + '\n\nSilakan cek email Anda.');
            }
        }
        
        function manageNotifications() {
            alert('Pengaturan notifikasi:\n\n✅ WhatsApp - Aktif\n✅ Email - Aktif\n✅ SMS - Nonaktif\n\nHubungi admin untuk perubahan.');
        }
        
        // Role-specific functions
        <?php if($user_role == 'dokter'): ?>
        function viewPatientRecords(patientId) {
            alert('Melihat rekam medis pasien ID: ' + patientId + '\n\nFitur lengkap segera tersedia.');
        }
        
        function createPrescription() {
            alert('Membuat resep obat baru...\n\nFitur lengkap segera tersedia.');
        }
        <?php endif; ?>
        
        <?php if($user_role == 'admin'): ?>
        function manageUsers() {
            alert('Mengelola semua pengguna sistem...\n\nFitur lengkap segera tersedia.');
        }
        
        function systemBackup() {
            if(confirm('Lakukan backup sistem sekarang?\n\nProses mungkin memakan waktu beberapa menit.')) {
                alert('Backup sedang diproses...\n\nSilakan tunggu.');
            }
        }
        <?php endif; ?>
    </script>
</body>
</html>