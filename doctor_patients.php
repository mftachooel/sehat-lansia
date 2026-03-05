<?php
require_once 'config.php';
requireLogin();

// Only doctors can access
if ($_SESSION['user_role'] != 'dokter') {
    header('Location: dashboard.php');
    exit();
}

$doctor_name = $_SESSION['user_name'];

// Get patients assigned to this doctor
$conn = mysqli_connect('localhost', 'root', '', 'db_sehat_lansia');
$query = "SELECT DISTINCT u.* FROM users u 
          INNER JOIN appointments a ON u.id = a.user_id 
          WHERE a.doctor_name LIKE '%$doctor_name%' 
          AND u.role = 'pasien'
          ORDER BY u.name";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien - <?php echo $doctor_name; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="dashboard.php" class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-user-md text-green-600 mr-2"></i>
                        Dr.<span class="text-green-600"><?php echo explode(' ', $doctor_name)[0]; ?></span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="profile.php" class="text-gray-700 hover:text-green-600">Profil</a>
                    <a href="dashboard.php" class="text-gray-700 hover:text-green-600">Dashboard</a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-2 text-green-800">
            <i class="fas fa-users mr-2"></i> Daftar Pasien Saya
        </h1>
        <p class="text-gray-600 mb-8">Pasien yang pernah berkonsultasi dengan <?php echo $doctor_name; ?></p>
        
        <!-- Patients Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while($patient = mysqli_fetch_assoc($result)): ?>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-green-600 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg"><?php echo $patient['name']; ?></h3>
                        <p class="text-gray-600 text-sm"><?php echo $patient['age']; ?> tahun</p>
                        <p class="text-gray-500 text-xs">ID: <?php echo $patient['id']; ?></p>
                    </div>
                </div>
                
                <div class="space-y-2 mb-6">
                    <?php if($patient['phone']): ?>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-phone text-gray-400 mr-2 w-4"></i>
                        <span><?php echo $patient['phone']; ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($patient['blood_type']): ?>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-tint text-gray-400 mr-2 w-4"></i>
                        <span>Gol. Darah: <?php echo $patient['blood_type']; ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($patient['allergies']): ?>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-allergies text-gray-400 mr-2 w-4"></i>
                        <span class="text-red-600">Alergi: <?php echo $patient['allergies']; ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="flex space-x-2">
                    <a href="https://wa.me/<?php echo $patient['phone']; ?>?text=Halo%20<?php echo urlencode($patient['name']); ?>%2C%20ini%20<?php echo urlencode($doctor_name); ?>%20dari%20Sehat%20Lansia" 
                       target="_blank"
                       class="flex-1 bg-green-500 hover:bg-green-600 text-white py-2 rounded text-center text-sm">
                        <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                    </a>
                    <button onclick="viewPatientRecords(<?php echo $patient['id']; ?>)" 
                            class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-2 rounded text-sm">
                        <i class="fas fa-file-medical mr-1"></i> Rekam
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="md:col-span-3 text-center py-12">
                <i class="fas fa-users-slash text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada pasien</h3>
                <p class="text-gray-600">Pasien akan muncul setelah membuat janji temu dengan Anda</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Back to Profile -->
        <div class="mt-8 text-center">
            <a href="profile.php" class="inline-flex items-center text-green-600 hover:text-green-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Profil
            </a>
        </div>
    </div>
    
    <script>
        function viewPatientRecords(patientId) {
            alert('Melihat rekam medis pasien ID: ' + patientId + '\n\nFitur lengkap dalam pengembangan.');
        }
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>