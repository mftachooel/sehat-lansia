<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $blood_pressure = sanitize($_POST['blood_pressure']);
    $blood_sugar = floatval($_POST['blood_sugar']);
    $heart_rate = intval($_POST['heart_rate']);
    $weight = floatval($_POST['weight']);
    $notes = sanitize($_POST['notes']);
    $record_date = sanitize($_POST['record_date']);
    
    // Validasi input
    if (!empty($blood_pressure) && !preg_match('/^\d{2,3}\/\d{2,3}$/', $blood_pressure)) {
        $error = "Format tekanan darah tidak valid. Gunakan format seperti 120/80";
    } else {
        // Insert data kesehatan
        $query = "INSERT INTO health_records (user_id, blood_pressure, blood_sugar, heart_rate, weight, notes, record_date) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "isddsss", $user_id, $blood_pressure, $blood_sugar, $heart_rate, $weight, $notes, $record_date);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Data kesehatan berhasil dicatat!";
            
            // Redirect ke medical records setelah 2 detik
            header("refresh:2;url=medical_records.php");
        } else {
            $error = "Gagal mencatat data kesehatan. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Kesehatan - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-poppins bg-gray-50 min-h-screen">
    <?php include 'navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <a href="medical_records.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Rekam Medis
            </a>
            
            <div class="bg-white rounded-xl shadow-md p-8">
                <h1 class="text-2xl font-bold text-dark mb-2">Catat Data Kesehatan</h1>
                <p class="text-gray-600 mb-8">Isi form di bawah untuk mencatat kondisi kesehatan Anda hari ini</p>
                
                <!-- Messages -->
                <?php if($success): ?>
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-green-700"><?php echo $success; ?></p>
                            <p class="text-green-600 text-sm">Anda akan diarahkan ke halaman rekam medis...</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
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
                
                <form method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Tekanan Darah</label>
                            <input type="text" name="blood_pressure" 
                                   class="w-full border border-gray-300 rounded-lg p-3"
                                   placeholder="120/80"
                                   pattern="\d{2,3}/\d{2,3}"
                                   title="Format: sistolik/diastolik, contoh: 120/80">
                            <p class="text-gray-500 text-xs mt-1">Format: angka/angka, contoh: 120/80</p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Gula Darah (mg/dL)</label>
                            <input type="number" step="0.1" name="blood_sugar" 
                                   class="w-full border border-gray-300 rounded-lg p-3"
                                   placeholder="110.5" min="0" max="500">
                            <p class="text-gray-500 text-xs mt-1">
                                Normal: &lt;100, Pra-diabetes: 100-125, Diabetes: &gt;=126
                            </p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Detak Jantung (BPM)</label>
                            <input type="number" name="heart_rate" 
                                   class="w-full border border-gray-300 rounded-lg p-3"
                                   placeholder="72" min="30" max="200">
                            <p class="text-gray-500 text-xs mt-1">
                                Normal dewasa: 60-100 BPM
                            </p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Berat Badan (kg)</label>
                            <input type="number" step="0.1" name="weight" 
                                   class="w-full border border-gray-300 rounded-lg p-3"
                                   placeholder="65.5" min="20" max="300">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Tanggal Pencatatan</label>
                        <input type="date" name="record_date" 
                               value="<?php echo date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Catatan Tambahan</label>
                        <textarea name="notes" rows="4" 
                                  class="w-full border border-gray-300 rounded-lg p-3"
                                  placeholder="Gejala yang dirasakan, aktivitas hari ini, atau catatan penting lainnya..."></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <a href="medical_records.php" 
                           class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 font-medium">
                            Batal
                        </a>
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                            <i class="fas fa-save mr-2"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Informasi Nilai Normal -->
            <div class="mt-8 bg-blue-50 rounded-xl p-6">
                <h3 class="text-lg font-bold text-blue-800 mb-4">📊 Panduan Nilai Normal</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h4 class="font-bold text-blue-700 mb-2">Tekanan Darah</h4>
                        <ul class="text-sm text-blue-600 space-y-1">
                            <li>• Normal: &lt;120/80 mmHg</li>
                            <li>• Pre-hipertensi: 120-139/80-89</li>
                            <li>• Hipertensi: &gt;=140/90</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-blue-700 mb-2">Gula Darah Puasa</h4>
                        <ul class="text-sm text-blue-600 space-y-1">
                            <li>• Normal: &lt;100 mg/dL</li>
                            <li>• Pra-diabetes: 100-125</li>
                            <li>• Diabetes: &gt;=126</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-blue-700 mb-2">Detak Jantung Istirahat</h4>
                        <ul class="text-sm text-blue-600 space-y-1">
                            <li>• Normal: 60-100 BPM</li>
                            <li>• Atlet: 40-60 BPM</li>
                            <li>• Konsultasi dokter jika: &lt;60 atau &gt;100</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>