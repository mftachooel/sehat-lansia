<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
$user_email = $_SESSION['user_email'];

// Get user statistics based on role
$conn = mysqli_connect('localhost', 'root', '', 'db_sehat_lansia');

if ($user_role == 'pasien') {
    // Patient stats
    $query = "SELECT COUNT(*) as total FROM health_records WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    $health_count = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM appointments WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    $appointment_count = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM medications WHERE user_id = $user_id AND status = 'active'";
    $result = mysqli_query($conn, $query);
    $medication_count = mysqli_fetch_assoc($result)['total'];
    
} elseif ($user_role == 'dokter') {
    // Doctor stats
    $query = "SELECT COUNT(DISTINCT user_id) as total FROM appointments WHERE doctor_name LIKE '%dr. Tachul%'";
    $result = mysqli_query($conn, $query);
    $total_patients = mysqli_fetch_assoc($result)['total'];
    
    $today = date('Y-m-d');
    $query = "SELECT COUNT(*) as total FROM appointments WHERE doctor_name LIKE '%dr. Tachul%' AND appointment_date >= '$today' AND status = 'confirmed'";
    $result = mysqli_query($conn, $query);
    $upcoming_appointments = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM medications WHERE prescribed_by LIKE '%dr. Tachul%'";
    $result = mysqli_query($conn, $query);
    $prescriptions = mysqli_fetch_assoc($result)['total'];
    
} elseif ($user_role == 'admin') {
    // Admin stats
    $query = "SELECT COUNT(*) as total FROM users";
    $result = mysqli_query($conn, $query);
    $total_users = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM products WHERE is_active = TRUE";
    $result = mysqli_query($conn, $query);
    $total_products = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as total FROM appointments";
    $result = mysqli_query($conn, $query);
    $total_appointments = mysqli_fetch_assoc($result)['total'];
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo getCurrentUserName(); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .role-badge {
            background: <?php 
                echo $user_role == 'admin' ? '#8b5cf6' : 
                      ($user_role == 'dokter' ? '#10b981' : '#3b82f6'); 
            ?>;
            color: white;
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
                    <div class="flex items-center">
                        <div class="w-8 h-8 <?php echo getRoleColor($user_role); ?> rounded-full flex items-center justify-center mr-2">
                            <i class="<?php echo getRoleIcon($user_role); ?>"></i>
                        </div>
                        <div>
                            <div class="font-medium"><?php echo $user_name; ?></div>
                            <div class="text-xs <?php echo $user_role == 'admin' ? 'text-purple-600' : 
                                                     ($user_role == 'dokter' ? 'text-green-600' : 'text-blue-600'); ?>">
                                <?php echo getRoleDisplayName($user_role); ?>
                            </div>
                        </div>
                    </div>
                    
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Welcome Message -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                Selamat Datang, <?php echo $user_name; ?>!
            </h1>
            <p class="text-gray-600">
                <?php echo date('l, d F Y'); ?> | 
                Role: <span class="font-bold <?php echo $user_role == 'admin' ? 'text-purple-600' : 
                                               ($user_role == 'dokter' ? 'text-green-600' : 'text-blue-600'); ?>">
                    <?php echo getRoleDisplayName($user_role); ?>
                </span>
            </p>
        </div>
        
        <!-- Show flash message if exists -->
        <?php echo showFlashMessage(); ?>
        
        <!-- Role-Specific Dashboard -->
        <?php if($user_role == 'pasien'): ?>
        <!-- PATIENT DASHBOARD -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $health_count; ?></div>
                <div class="text-gray-700 font-medium">Catatan Kesehatan</div>
                <a href="medical_records.php" class="block mt-4 text-blue-600 hover:text-blue-800 text-sm">
                    Lihat semua →
                </a>
            </div>

            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-yellow-600 mb-2"><?php echo $medication_count; ?></div>
                <div class="text-gray-700 font-medium">Obat Aktif</div>
                <a href="medications.php" class="block mt-4 text-yellow-600 hover:text-yellow-800 text-sm">
                    Kelola obat →
                </a>
            </div>
        </div>
        
        <!-- Quick Actions for Patients -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Aksi Cepat</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="record_health.php" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg text-center">
                    <i class="fas fa-plus-circle text-blue-600 text-2xl mb-2"></i>
                    <div class="font-medium">Catat Kesehatan</div>
                </a>
                                
                <a href="products.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg text-center">
                    <i class="fas fa-pills text-purple-600 text-2xl mb-2"></i>
                    <div class="font-medium">Beli Obat</div>
                </a>
                
                <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg text-center">
                    <i class="fab fa-whatsapp text-green-600 text-2xl mb-2"></i>
                    <div class="font-medium">Konsultasi</div>
                </a>
            </div>
        </div>
        
        <?php elseif($user_role == 'dokter'): ?>
        <!-- DOCTOR DASHBOARD -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $total_patients; ?></div>
                <div class="text-gray-700 font-medium">Total Pasien</div>
                <a href="doctor_patients.php" class="block mt-4 text-green-600 hover:text-green-800 text-sm">
                    Lihat pasien →
                </a>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $upcoming_appointments; ?></div>
                <div class="text-gray-700 font-medium">Janji Mendatang</div>
                <a href="doctor_appointments.php" class="block mt-4 text-blue-600 hover:text-blue-800 text-sm">
                    Lihat jadwal →
                </a>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-purple-600 mb-2"><?php echo $prescriptions; ?></div>
                <div class="text-gray-700 font-medium">Resep Obat</div>
                <a href="doctor_prescriptions.php" class="block mt-4 text-purple-600 hover:text-purple-800 text-sm">
                    Buat resep →
                </a>
            </div>
        </div>
        
        <!-- Doctor Quick Actions -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Aksi Dokter</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="doctor_patients.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg text-center">
                    <i class="fas fa-users text-green-600 text-2xl mb-2"></i>
                    <div class="font-medium">Pasien Saya</div>
                </a>
                
                <a href="https://wa.me/<?php echo getDoctorWhatsApp(); ?>" target="_blank" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg text-center">
                    <i class="fab fa-whatsapp text-blue-600 text-2xl mb-2"></i>
                    <div class="font-medium">WhatsApp</div>
                </a>
                
                <a href="consultation.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg text-center">
                    <i class="fas fa-comments text-purple-600 text-2xl mb-2"></i>
                    <div class="font-medium">Konsultasi</div>
                </a>
                
                <a href="profile.php" class="bg-yellow-50 hover:bg-yellow-100 p-4 rounded-lg text-center">
                    <i class="fas fa-user-md text-yellow-600 text-2xl mb-2"></i>
                    <div class="font-medium">Profil Dokter</div>
                </a>
            </div>
        </div>
        
        <?php elseif($user_role == 'admin'): ?>
        <!-- ADMIN DASHBOARD -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-purple-600 mb-2"><?php echo $total_users; ?></div>
                <div class="text-gray-700 font-medium">Total User</div>
                <a href="admin_users.php" class="block mt-4 text-purple-600 hover:text-purple-800 text-sm">
                    Kelola user →
                </a>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $total_products; ?></div>
                <div class="text-gray-700 font-medium">Produk Obat</div>
                <a href="products.php" class="block mt-4 text-blue-600 hover:text-blue-800 text-sm">
                    Kelola obat →
                </a>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $total_appointments; ?></div>
                <div class="text-gray-700 font-medium">Janji Temu</div>
                <a href="admin_reports.php" class="block mt-4 text-green-600 hover:text-green-800 text-sm">
                    Lihat laporan →
                </a>
            </div>
        </div>
        
        <!-- Admin Quick Actions -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Administrasi Sistem</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="admin_users.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg text-center">
                    <i class="fas fa-users-cog text-purple-600 text-2xl mb-2"></i>
                    <div class="font-medium">Kelola User</div>
                </a>
                
                <a href="setup.php" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg text-center">
                    <i class="fas fa-tools text-blue-600 text-2xl mb-2"></i>
                    <div class="font-medium">Setup</div>
                </a>
                
                <a href="admin_reports.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg text-center">
                    <i class="fas fa-chart-bar text-green-600 text-2xl mb-2"></i>
                    <div class="font-medium">Laporan</div>
                </a>
                
                <a href="profile.php" class="bg-yellow-50 hover:bg-yellow-100 p-4 rounded-lg text-center">
                    <i class="fas fa-user-cog text-yellow-600 text-2xl mb-2"></i>
                    <div class="font-medium">Admin Panel</div>
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Common Features for All Roles -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6 flex items-center">
                    <i class="<?php echo getRoleIcon($user_role); ?> mr-2 
                        <?php echo $user_role == 'admin' ? 'text-purple-600' : 
                               ($user_role == 'dokter' ? 'text-green-600' : 'text-blue-600'); ?>"></i>
                    Profil Anda
                </h2>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nama:</span>
                        <span class="font-medium"><?php echo $user_name; ?></span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-medium"><?php echo $user_email; ?></span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Role:</span>
                        <span class="px-3 py-1 rounded-full text-sm <?php echo getRoleColor($user_role); ?>">
                            <?php echo getRoleDisplayName($user_role); ?>
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID User:</span>
                        <span class="font-medium">#<?php echo $user_id; ?></span>
                    </div>
                </div>
                
                <a href="profile.php" class="block mt-6 text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium">
                    <i class="fas fa-user-edit mr-2"></i> Lihat Profil Lengkap
                </a>
            </div>
            
            <!-- Quick Links -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6">Tautan Cepat</h2>
                
                <div class="space-y-3">
                    <a href="products.php" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-pills text-blue-600 mr-3"></i>
                        <div>
                            <div class="font-medium">Produk Obat</div>
                            <div class="text-sm text-gray-500">Beli obat & alat kesehatan</div>
                        </div>
                    </a>
                    
                    <a href="consultation.php" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-comments text-green-600 mr-3"></i>
                        <div>
                            <div class="font-medium">Konsultasi</div>
                            <div class="text-sm text-gray-500">Chat dengan dokter</div>
                        </div>
                    </a>
                    
                    <a href="medical_records.php" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-file-medical text-red-600 mr-3"></i>
                        <div>
                            <div class="font-medium">Rekam Medis</div>
                            <div class="text-sm text-gray-500">Lihat riwayat kesehatan</div>
                        </div>
                    </a>
                    
                    <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                        <i class="fab fa-whatsapp text-green-500 mr-3"></i>
                        <div>
                            <div class="font-medium">WhatsApp Dokter</div>
                            <div class="text-sm text-gray-500"><?php echo getDoctorWhatsApp(); ?></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-4">Anda login sebagai: 
                <span class="font-bold <?php echo $user_role == 'admin' ? 'text-purple-400' : 
                                               ($user_role == 'dokter' ? 'text-green-400' : 'text-blue-400'); ?>">
                    <?php echo $user_name; ?>
                </span>
            </p>
            <p class="text-gray-400 text-sm">
                Role: <?php echo getRoleDisplayName($user_role); ?> | 
                Email: <?php echo $user_email; ?> | 
                Terakhir login: <?php echo date('d/m/Y H:i'); ?>
            </p>
        </div>
    </footer>
</body>
</html>