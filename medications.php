<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Proses tambah obat baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_medication'])) {
    $medicine_name = sanitize($_POST['medicine_name']);
    $dosage = sanitize($_POST['dosage']);
    $frequency = sanitize($_POST['frequency']);
    $start_date = sanitize($_POST['start_date']);
    $end_date = sanitize($_POST['end_date']);
    $time_of_day = sanitize($_POST['time_of_day']);
    $instructions = sanitize($_POST['instructions']);
    $prescribed_by = sanitize($_POST['prescribed_by']);
    
    // Insert obat baru
    $query = "INSERT INTO medications (user_id, medicine_name, dosage, frequency, start_date, end_date, time_of_day, instructions, prescribed_by, status) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "issssssss", $user_id, $medicine_name, $dosage, $frequency, $start_date, $end_date, $time_of_day, $instructions, $prescribed_by);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Obat berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan obat. Silakan coba lagi.";
    }
}

// Proses update status obat
if (isset($_GET['update_status'])) {
    $medication_id = intval($_GET['update_status']);
    $new_status = sanitize($_GET['status']);
    
    $query = "UPDATE medications SET status = ? WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sii", $new_status, $medication_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Status obat berhasil diupdate!";
    } else {
        $error = "Gagal mengupdate status obat.";
    }
}

// Ambil semua obat user
$query = "SELECT * FROM medications WHERE user_id = ? ORDER BY status, end_date DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengobatan - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-poppins bg-gray-50 min-h-screen">
    <?php include 'navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-dark">Manajemen Pengobatan</h1>
            <button onclick="showAddForm()" 
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Obat
            </button>
        </div>
        
        <!-- Messages -->
        <?php if($success): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-green-700"><?php echo $success; ?></p>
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
        
        <!-- Form Tambah Obat (Modal) -->
        <div id="addFormModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Tambah Obat Baru</h3>
                    <button onclick="hideAddForm()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="add_medication" value="1">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Nama Obat</label>
                            <input type="text" name="medicine_name" required 
                                   class="w-full border border-gray-300 rounded-lg p-3"
                                   placeholder="Contoh: Metformin 500mg">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Dosis</label>
                            <input type="text" name="dosage" required 
                                   class="w-full border border-gray-300 rounded-lg p-3"
                                   placeholder="Contoh: 1 tablet">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Frekuensi</label>
                            <select name="frequency" required class="w-full border border-gray-300 rounded-lg p-3">
                                <option value="">Pilih Frekuensi...</option>
                                <option value="1x sehari">1x sehari</option>
                                <option value="2x sehari">2x sehari</option>
                                <option value="3x sehari">3x sehari</option>
                                <option value="4x sehari">4x sehari</option>
                                <option value="Saat diperlukan">Saat diperlukan</option>
                                <option value="Mingguan">Mingguan</option>
                                <option value="Bulanan">Bulanan</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Waktu Minum</label>
                            <select name="time_of_day" class="w-full border border-gray-300 rounded-lg p-3">
                                <option value="pagi">Pagi</option>
                                <option value="siang">Siang</option>
                                <option value="sore">Sore</option>
                                <option value="malam">Malam</option>
                                <option value="sebelum_makan">Sebelum Makan</option>
                                <option value="setelah_makan">Setelah Makan</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Tanggal Mulai</label>
                            <input type="date" name="start_date" required 
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Tanggal Berakhir</label>
                            <input type="date" name="end_date" 
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Instruksi Khusus</label>
                        <textarea name="instructions" rows="3" 
                                  class="w-full border border-gray-300 rounded-lg p-3"
                                  placeholder="Instruksi minum obat, efek samping yang perlu diwaspadai, dll."></textarea>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Diresepkan Oleh</label>
                        <input type="text" name="prescribed_by" 
                               class="w-full border border-gray-300 rounded-lg p-3"
                               placeholder="Contoh: Dr. Ahmad Wijaya">
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="hideAddForm()" 
                                class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                            Simpan Obat
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Statistik Pengobatan -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-blue-600 mb-2">
                    <?php 
                    $active_query = "SELECT COUNT(*) as total FROM medications WHERE user_id = ? AND status = 'active'";
                    $stmt = mysqli_prepare($conn, $active_query);
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $active_result = mysqli_stmt_get_result($stmt);
                    $active = mysqli_fetch_assoc($active_result);
                    echo $active['total'];
                    ?>
                </div>
                <p class="text-gray-600">Obat Aktif</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-green-600 mb-2">
                    <?php 
                    $today = date('Y-m-d');
                    $today_query = "SELECT COUNT(*) as total FROM medications WHERE user_id = ? AND status = 'active' AND start_date <= ? AND (end_date >= ? OR end_date IS NULL)";
                    $stmt = mysqli_prepare($conn, $today_query);
                    mysqli_stmt_bind_param($stmt, "iss", $user_id, $today, $today);
                    mysqli_stmt_execute($stmt);
                    $today_result = mysqli_stmt_get_result($stmt);
                    $today_count = mysqli_fetch_assoc($today_result);
                    echo $today_count['total'];
                    ?>
                </div>
                <p class="text-gray-600">Hari Ini</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-yellow-600 mb-2">
                    <?php 
                    $expiring_query = "SELECT COUNT(*) as total FROM medications WHERE user_id = ? AND status = 'active' AND end_date BETWEEN ? AND DATE_ADD(?, INTERVAL 7 DAY)";
                    $stmt = mysqli_prepare($conn, $expiring_query);
                    mysqli_stmt_bind_param($stmt, "iss", $user_id, $today, $today);
                    mysqli_stmt_execute($stmt);
                    $expiring_result = mysqli_stmt_get_result($stmt);
                    $expiring = mysqli_fetch_assoc($expiring_result);
                    echo $expiring['total'];
                    ?>
                </div>
                <p class="text-gray-600">Habis 7 Hari</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-red-600 mb-2">
                    <?php 
                    $expired_query = "SELECT COUNT(*) as total FROM medications WHERE user_id = ? AND status = 'active' AND end_date < ?";
                    $stmt = mysqli_prepare($conn, $expired_query);
                    mysqli_stmt_bind_param($stmt, "is", $user_id, $today);
                    mysqli_stmt_execute($stmt);
                    $expired_result = mysqli_stmt_get_result($stmt);
                    $expired = mysqli_fetch_assoc($expired_result);
                    echo $expired['total'];
                    ?>
                </div>
                <p class="text-gray-600">Kedaluwarsa</p>
            </div>
        </div>
        
        <!-- Daftar Pengobatan -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold">Daftar Pengobatan</h2>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">Nama Obat</th>
                            <th class="p-4 text-left">Dosis & Frekuensi</th>
                            <th class="p-4 text-left">Periode</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($med = mysqli_fetch_assoc($result)): 
                            $status_class = '';
                            $status_text = '';
                            $is_expired = false;
                            
                            if ($med['status'] == 'active') {
                                if (!empty($med['end_date']) && strtotime($med['end_date']) < time()) {
                                    $status_class = 'bg-red-100 text-red-800';
                                    $status_text = 'Kedaluwarsa';
                                    $is_expired = true;
                                } else {
                                    $status_class = 'bg-green-100 text-green-800';
                                    $status_text = 'Aktif';
                                }
                            } elseif ($med['status'] == 'completed') {
                                $status_class = 'bg-blue-100 text-blue-800';
                                $status_text = 'Selesai';
                            } else {
                                $status_class = 'bg-gray-100 text-gray-800';
                                $status_text = ucfirst($med['status']);
                            }
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4">
                                <div class="font-bold"><?php echo htmlspecialchars($med['medicine_name']); ?></div>
                                <?php if(!empty($med['prescribed_by'])): ?>
                                <div class="text-sm text-gray-600">Oleh: <?php echo htmlspecialchars($med['prescribed_by']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <div class="font-medium"><?php echo htmlspecialchars($med['dosage']); ?></div>
                                <div class="text-sm text-gray-600">
                                    <?php echo htmlspecialchars($med['frequency']); ?>
                                    <?php if(!empty($med['time_of_day'])): ?>
                                    (<?php 
                                    $time_map = [
                                        'pagi' => 'Pagi',
                                        'siang' => 'Siang', 
                                        'sore' => 'Sore',
                                        'malam' => 'Malam',
                                        'sebelum_makan' => 'Sebelum Makan',
                                        'setelah_makan' => 'Setelah Makan'
                                    ];
                                    echo $time_map[$med['time_of_day']] ?? $med['time_of_day'];
                                    ?>)
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="p-4">
                                <div>Mulai: <?php echo date('d M Y', strtotime($med['start_date'])); ?></div>
                                <?php if(!empty($med['end_date'])): ?>
                                <div class="text-sm <?php echo $is_expired ? 'text-red-600' : 'text-gray-600'; ?>">
                                    Selesai: <?php echo date('d M Y', strtotime($med['end_date'])); ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm <?php echo $status_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="flex space-x-2">
                                    <?php if($med['status'] == 'active'): ?>
                                    <a href="?update_status=<?php echo $med['id']; ?>&status=completed" 
                                       onclick="return confirm('Tandai obat ini sebagai selesai?')"
                                       class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded text-sm">
                                        Selesai
                                    </a>
                                    <a href="?update_status=<?php echo $med['id']; ?>&status=stopped" 
                                       onclick="return confirm('Hentikan pengobatan ini?')"
                                       class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded text-sm">
                                        Hentikan
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($med['instructions'])): ?>
                                    <button onclick="showInstructions('<?php echo addslashes($med['instructions']); ?>')" 
                                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded text-sm">
                                        Instruksi
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-pills text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada data pengobatan</h3>
                <p class="text-gray-600 mb-6">Tambahkan obat yang sedang Anda konsumsi</p>
                <button onclick="showAddForm()" 
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                    Tambah Obat Pertama
                </button>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Jadwal Minum Obat Hari Ini -->
        <div class="mt-8 bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold mb-6">Jadwal Minum Obat Hari Ini</h2>
            
            <?php
            $today_query = "SELECT * FROM medications WHERE user_id = ? AND status = 'active' AND start_date <= ? AND (end_date >= ? OR end_date IS NULL)";
            $stmt = mysqli_prepare($conn, $today_query);
            mysqli_stmt_bind_param($stmt, "iss", $user_id, $today, $today);
            mysqli_stmt_execute($stmt);
            $today_result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($today_result) > 0):
                $meds_by_time = [];
                while($med = mysqli_fetch_assoc($today_result)) {
                    $time = $med['time_of_day'] ?? 'lainnya';
                    if (!isset($meds_by_time[$time])) {
                        $meds_by_time[$time] = [];
                    }
                    $meds_by_time[$time][] = $med;
                }
                
                $time_order = ['pagi', 'siang', 'sore', 'malam', 'sebelum_makan', 'setelah_makan', 'lainnya'];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($time_order as $time): 
                    if (!empty($meds_by_time[$time])):
                        $time_name = [
                            'pagi' => '🌅 Pagi',
                            'siang' => '☀️ Siang',
                            'sore' => '🌇 Sore',
                            'malam' => '🌙 Malam',
                            'sebelum_makan' => '🍽️ Sebelum Makan',
                            'setelah_makan' => '🍽️ Setelah Makan',
                            'lainnya' => '📋 Lainnya'
                        ][$time] ?? $time;
                ?>
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-bold text-lg mb-3"><?php echo $time_name; ?></h3>
                    <ul class="space-y-3">
                        <?php foreach($meds_by_time[$time] as $med): ?>
                        <li class="flex items-start">
                            <input type="checkbox" id="med_<?php echo $med['id']; ?>" 
                                   class="mt-1 mr-2" 
                                   onchange="toggleMedicationTaken(<?php echo $med['id']; ?>)">
                            <div>
                                <label for="med_<?php echo $med['id']; ?>" class="font-medium cursor-pointer">
                                    <?php echo htmlspecialchars($med['medicine_name']); ?>
                                </label>
                                <div class="text-sm text-gray-600">
                                    <?php echo htmlspecialchars($med['dosage']); ?>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-4">
                <p class="text-gray-600">Tidak ada jadwal minum obat untuk hari ini</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showAddForm() {
            document.getElementById('addFormModal').classList.remove('hidden');
        }
        
        function hideAddForm() {
            document.getElementById('addFormModal').classList.add('hidden');
        }
        
        function showInstructions(instructions) {
            alert('Instruksi: ' + instructions);
        }
        
        function toggleMedicationTaken(medId) {
            const checkbox = document.getElementById('med_' + medId);
            const status = checkbox.checked ? 'completed' : 'active';
            
            // Simpan status minum obat
            alert('Obat ID ' + medId + ' ditandai sebagai ' + (checkbox.checked ? 'sudah diminum' : 'belum diminum'));
            
            // Di implementasi nyata, kirim request ke server
            // fetch(`update_medication_status.php?id=${medId}&status=${status}`);
        }
        
        // Close modal when clicking outside
        document.getElementById('addFormModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideAddForm();
            }
        });
        
        // Set default start date to today
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.querySelector('input[name="start_date"]');
            if (startDateInput && !startDateInput.value) {
                startDateInput.value = new Date().toISOString().split('T')[0];
            }
        });
    </script>
</body>
</html>