[file name]: appointments.php
[file content begin]
<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Ambil daftar dokter untuk dropdown
$doctors_query = "SELECT id, name, specialization FROM users WHERE role = 'dokter' AND is_active = 1";
$doctors_result = mysqli_query($conn, $doctors_query);
$doctors = [];
while ($row = mysqli_fetch_assoc($doctors_result)) {
    $doctors[] = $row;
}

// Proses pembuatan janji temu baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $doctor_id = sanitize($_POST['doctor_id']);
    $doctor_name = sanitize($_POST['doctor_name']);
    $appointment_date = sanitize($_POST['appointment_date']);
    $appointment_time = sanitize($_POST['appointment_time']);
    $reason = sanitize($_POST['reason']);
    $symptoms = sanitize($_POST['symptoms']);
    
    // Cek apakah dokter tersedia
    $check_query = "SELECT * FROM appointments 
                   WHERE doctor_id = ? 
                   AND appointment_date = ? 
                   AND appointment_time = ? 
                   AND status IN ('confirmed', 'scheduled')";
    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "iss", $doctor_id, $appointment_date, $appointment_time);
    mysqli_stmt_execute($stmt);
    $check_result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Dokter tidak tersedia pada waktu tersebut. Silakan pilih waktu lain.";
    } else {
        // Insert janji temu
        $query = "INSERT INTO appointments (user_id, doctor_id, doctor_name, appointment_date, appointment_time, reason, symptoms, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iisssss", $user_id, $doctor_id, $doctor_name, $appointment_date, $appointment_time, $reason, $symptoms);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = "Janji temu berhasil dibuat! Menunggu konfirmasi dokter.";
            
            // Tambah notifikasi
            $notif_query = "INSERT INTO notifications (user_id, title, message, type, related_id, related_type) 
                           VALUES (?, 'Janji Temu Dibuat', 'Janji temu dengan $doctor_name berhasil dibuat', 'appointment', LAST_INSERT_ID(), 'appointment')";
            mysqli_query($conn, $notif_query);
        } else {
            $error = "Gagal membuat janji temu. Silakan coba lagi.";
        }
    }
}

// Proses pembatalan janji temu
if (isset($_GET['cancel'])) {
    $appointment_id = intval($_GET['cancel']);
    
    $query = "UPDATE appointments SET status = 'cancelled' WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $appointment_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Janji temu berhasil dibatalkan.";
    } else {
        $error = "Gagal membatalkan janji temu.";
    }
}

// Ambil semua janji temu user
$query = "SELECT a.*, u.specialization 
          FROM appointments a 
          LEFT JOIN users u ON a.doctor_id = u.id 
          WHERE a.user_id = ? 
          ORDER BY appointment_date DESC, appointment_time DESC";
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
    <title>Janji Temu - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-poppins bg-gray-50 min-h-screen">
    <?php include 'navbar.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-dark">Janji Temu Dokter</h1>
            <button onclick="showAppointmentForm()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center">
                <i class="fas fa-plus mr-2"></i> Buat Janji Baru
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
        
        <!-- Form Buat Janji Temu (Modal) -->
        <div id="appointmentFormModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Buat Janji Temu Baru</h3>
                    <button onclick="hideAppointmentForm()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="create" value="1">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Pilih Dokter</label>
                            <select id="doctor_select" name="doctor_id" required 
                                    onchange="updateDoctorName()"
                                    class="w-full border border-gray-300 rounded-lg p-3">
                                <option value="">Pilih Dokter...</option>
                                <?php foreach($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>" 
                                        data-name="<?php echo htmlspecialchars($doctor['name']); ?>">
                                    <?php echo htmlspecialchars($doctor['name']); ?>
                                    <?php if(!empty($doctor['specialization'])): ?>
                                    - <?php echo htmlspecialchars($doctor['specialization']); ?>
                                    <?php endif; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" id="doctor_name" name="doctor_name" value="">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Tanggal</label>
                            <input type="date" name="appointment_date" required 
                                   min="<?php echo date('Y-m-d'); ?>" 
                                   class="w-full border border-gray-300 rounded-lg p-3">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Waktu</label>
                            <select name="appointment_time" required class="w-full border border-gray-300 rounded-lg p-3">
                                <option value="">Pilih Waktu...</option>
                                <option value="08:00:00">08:00 - 08:30</option>
                                <option value="08:30:00">08:30 - 09:00</option>
                                <option value="09:00:00">09:00 - 09:30</option>
                                <option value="09:30:00">09:30 - 10:00</option>
                                <option value="10:00:00">10:00 - 10:30</option>
                                <option value="10:30:00">10:30 - 11:00</option>
                                <option value="11:00:00">11:00 - 11:30</option>
                                <option value="11:30:00">11:30 - 12:00</option>
                                <option value="13:00:00">13:00 - 13:30</option>
                                <option value="13:30:00">13:30 - 14:00</option>
                                <option value="14:00:00">14:00 - 14:30</option>
                                <option value="14:30:00">14:30 - 15:00</option>
                                <option value="15:00:00">15:00 - 15:30</option>
                                <option value="15:30:00">15:30 - 16:00</option>
                                <option value="16:00:00">16:00 - 16:30</option>
                                <option value="16:30:00">16:30 - 17:00</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Alasan Konsultasi</label>
                        <input type="text" name="reason" required 
                               class="w-full border border-gray-300 rounded-lg p-3"
                               placeholder="Contoh: Kontrol tekanan darah, konsultasi diabetes, dll.">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Gejala yang Dirasakan</label>
                        <textarea name="symptoms" rows="3" 
                                  class="w-full border border-gray-300 rounded-lg p-3"
                                  placeholder="Jelaskan gejala yang Anda alami (jika ada)..."></textarea>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="hideAppointmentForm()" 
                                class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                            Buat Janji Temu
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Daftar Janji Temu -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold">Riwayat Janji Temu</h2>
            </div>
            
            <?php if(mysqli_num_rows($result) > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">Dokter</th>
                            <th class="p-4 text-left">Tanggal & Waktu</th>
                            <th class="p-4 text-left">Alasan</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($appointment = mysqli_fetch_assoc($result)): 
                            $status_class = '';
                            $status_text = '';
                            switch($appointment['status']) {
                                case 'pending':
                                    $status_class = 'bg-yellow-100 text-yellow-800';
                                    $status_text = 'Menunggu';
                                    break;
                                case 'confirmed':
                                    $status_class = 'bg-green-100 text-green-800';
                                    $status_text = 'Dikonfirmasi';
                                    break;
                                case 'in_progress':
                                    $status_class = 'bg-blue-100 text-blue-800';
                                    $status_text = 'Berlangsung';
                                    break;
                                case 'completed':
                                    $status_class = 'bg-gray-100 text-gray-800';
                                    $status_text = 'Selesai';
                                    break;
                                case 'cancelled':
                                    $status_class = 'bg-red-100 text-red-800';
                                    $status_text = 'Dibatalkan';
                                    break;
                            }
                            
                            $can_cancel = in_array($appointment['status'], ['pending', 'confirmed']);
                            $is_upcoming = strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time']) > time();
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4">
                                <div class="font-bold"><?php echo htmlspecialchars($appointment['doctor_name']); ?></div>
                                <?php if(!empty($appointment['specialization'])): ?>
                                <div class="text-sm text-gray-600"><?php echo htmlspecialchars($appointment['specialization']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <div><?php echo date('d M Y', strtotime($appointment['appointment_date'])); ?></div>
                                <div class="text-sm text-gray-600"><?php echo date('H:i', strtotime($appointment['appointment_time'])); ?></div>
                            </td>
                            <td class="p-4">
                                <div class="font-medium"><?php echo htmlspecialchars($appointment['reason']); ?></div>
                                <?php if(!empty($appointment['symptoms'])): ?>
                                <div class="text-sm text-gray-600 mt-1"><?php echo htmlspecialchars(substr($appointment['symptoms'], 0, 50)); ?>...</div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm <?php echo $status_class; ?>">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="flex space-x-2">
                                    <?php if($can_cancel && $is_upcoming): ?>
                                    <a href="?cancel=<?php echo $appointment['id']; ?>" 
                                       onclick="return confirm('Yakin ingin membatalkan janji temu ini?')"
                                       class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded text-sm">
                                        Batalkan
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if($appointment['status'] == 'confirmed' && $is_upcoming): ?>
                                    <button onclick="joinAppointment(<?php echo $appointment['id']; ?>)" 
                                            class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded text-sm">
                                        Join
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if($appointment['status'] == 'completed' && !empty($appointment['diagnosis'])): ?>
                                    <button onclick="viewDetails(<?php echo $appointment['id']; ?>)" 
                                            class="bg-green-100 hover:bg-green-200 text-green-700 px-3 py-1 rounded text-sm">
                                        Detail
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
                <i class="fas fa-calendar text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada janji temu</h3>
                <p class="text-gray-600 mb-6">Jadwalkan janji temu pertama Anda dengan dokter</p>
                <button onclick="showAppointmentForm()" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    Buat Janji Pertama
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showAppointmentForm() {
            document.getElementById('appointmentFormModal').classList.remove('hidden');
        }
        
        function hideAppointmentForm() {
            document.getElementById('appointmentFormModal').classList.add('hidden');
        }
        
        function updateDoctorName() {
            const select = document.getElementById('doctor_select');
            const selectedOption = select.options[select.selectedIndex];
            const doctorName = selectedOption.getAttribute('data-name');
            document.getElementById('doctor_name').value = doctorName;
        }
        
        function joinAppointment(appointmentId) {
            alert('Bergabung ke janji temu ID: ' + appointmentId);
            // Di implementasi nyata: window.location.href = 'video_call.php?id=' + appointmentId;
        }
        
        function viewDetails(appointmentId) {
            alert('Melihat detail janji temu ID: ' + appointmentId);
            // Di implementasi nyata: window.location.href = 'appointment_details.php?id=' + appointmentId;
        }
        
        // Close modal when clicking outside
        document.getElementById('appointmentFormModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideAppointmentForm();
            }
        });
    </script>
</body>
</html>
[file content end]