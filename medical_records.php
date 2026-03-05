<?php
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Ambil semua data kesehatan
$query = "SELECT * FROM health_records WHERE user_id = ? ORDER BY record_date DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$health_result = mysqli_stmt_get_result($stmt);

// Hitung statistik dengan statement terpisah
$stats_query = "
    SELECT 
        AVG(CAST(SUBSTRING_INDEX(blood_pressure, '/', 1) AS UNSIGNED)) as avg_systolic,
        AVG(CAST(SUBSTRING_INDEX(blood_pressure, '/', -1) AS UNSIGNED)) as avg_diastolic,
        AVG(blood_sugar) as avg_blood_sugar,
        AVG(heart_rate) as avg_heart_rate,
        AVG(weight) as avg_weight,
        COUNT(*) as total_records
    FROM health_records 
    WHERE user_id = ?
";
$stmt2 = mysqli_prepare($conn, $stats_query);
mysqli_stmt_bind_param($stmt2, "i", $user_id);
mysqli_stmt_execute($stmt2);
$stats_result = mysqli_stmt_get_result($stmt2);
$stats = mysqli_fetch_assoc($stats_result) ?: [];
mysqli_stmt_close($stmt2);

// Simpan data untuk chart
$health_records_data = [];
$dates = [];
$systolic = [];
$diastolic = [];
$blood_sugar = [];
$heart_rate = [];

// Reset pointer result
mysqli_data_seek($health_result, 0);

while($record = mysqli_fetch_assoc($health_result)) {
    $health_records_data[] = $record;
    
    $dates[] = date('d M', strtotime($record['record_date']));
    
    if (!empty($record['blood_pressure'])) {
        $bp = explode('/', $record['blood_pressure']);
        if (count($bp) == 2) {
            $systolic[] = intval($bp[0]);
            $diastolic[] = intval($bp[1]);
        } else {
            $systolic[] = null;
            $diastolic[] = null;
        }
    } else {
        $systolic[] = null;
        $diastolic[] = null;
    }
    
    $blood_sugar[] = $record['blood_sugar'] ?? null;
    $heart_rate[] = $record['heart_rate'] ?? null;
}

// Reverse arrays to show chronological order
$dates = array_reverse($dates);
$systolic = array_reverse($systolic);
$diastolic = array_reverse($diastolic);
$blood_sugar = array_reverse($blood_sugar);
$heart_rate = array_reverse($heart_rate);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#10b981',
                        accent: '#8b5cf6',
                        dark: '#1f2937',
                        light: '#f8fafc'
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="font-poppins bg-gray-50 min-h-screen">
    <?php 
    // Cek apakah navbar.php ada, jika tidak tampilkan navigation sederhana
    if (file_exists('navbar.php')) {
        include 'navbar.php'; 
    } else {
        // Fallback navigation jika navbar.php tidak ada
        echo '
        <nav class="bg-white shadow-lg">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <a href="dashboard.php" class="flex items-center text-dark">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-2">
                            <i class="fas fa-heartbeat text-white"></i>
                        </div>
                        <span class="text-xl font-bold">Sehat<span class="text-blue-600">Lansia</span></span>
                    </a>
                    <a href="dashboard.php" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </nav>';
    }
    ?>
    
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-dark mb-8">Rekam Medis</h1>
        
        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-blue-600 mb-2">
                    <?php echo isset($stats['total_records']) ? $stats['total_records'] : 0; ?>
                </div>
                <p class="text-gray-600">Total Pencatatan</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-red-600 mb-2">
                    <?php echo isset($stats['avg_systolic']) ? round($stats['avg_systolic'], 0) : 0; ?>/
                    <?php echo isset($stats['avg_diastolic']) ? round($stats['avg_diastolic'], 0) : 0; ?>
                </div>
                <p class="text-gray-600">Tekanan Darah Rata-rata</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-purple-600 mb-2">
                    <?php echo isset($stats['avg_blood_sugar']) ? round($stats['avg_blood_sugar'], 1) : 0; ?>
                </div>
                <p class="text-gray-600">Gula Darah Rata-rata</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-green-600 mb-2">
                    <?php echo isset($stats['avg_heart_rate']) ? round($stats['avg_heart_rate'], 0) : 0; ?>
                </div>
                <p class="text-gray-600">Detak Jantung Rata-rata</p>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl font-bold text-yellow-600 mb-2">
                    <?php echo isset($stats['avg_weight']) ? round($stats['avg_weight'], 1) : 0; ?> kg
                </div>
                <p class="text-gray-600">Berat Badan Rata-rata</p>
            </div>
        </div>
        
        <!-- Grafik -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6">Perkembangan Tekanan Darah</h2>
                <canvas id="bloodPressureChart"></canvas>
            </div>
            
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-bold mb-6">Perkembangan Gula Darah</h2>
                <canvas id="bloodSugarChart"></canvas>
            </div>
        </div>
        
        <!-- Form Input Data Kesehatan -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h2 class="text-xl font-bold mb-6">Catat Data Kesehatan Baru</h2>
            
            <form method="POST" action="record_health.php">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <div>
                        <label class="block text-gray-700 mb-2">Tekanan Darah</label>
                        <input type="text" name="blood_pressure" 
                               class="w-full border border-gray-300 rounded-lg p-3"
                               placeholder="120/80" 
                               pattern="\d{2,3}/\d{2,3}"
                               title="Contoh: 120/80">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2">Gula Darah (mg/dL)</label>
                        <input type="number" step="0.1" name="blood_sugar" 
                               class="w-full border border-gray-300 rounded-lg p-3"
                               placeholder="110.5"
                               min="0" max="500">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2">Detak Jantung (BPM)</label>
                        <input type="number" name="heart_rate" 
                               class="w-full border border-gray-300 rounded-lg p-3"
                               placeholder="72"
                               min="30" max="200">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2">Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="weight" 
                               class="w-full border border-gray-300 rounded-lg p-3"
                               placeholder="65.5"
                               min="20" max="300">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2">Tanggal</label>
                        <input type="date" name="record_date" 
                               value="<?php echo date('Y-m-d'); ?>"
                               max="<?php echo date('Y-m-d'); ?>"
                               class="w-full border border-gray-300 rounded-lg p-3">
                    </div>
                </div>
                
                <div class="mt-6">
                    <label class="block text-gray-700 mb-2">Catatan</label>
                    <textarea name="notes" rows="3" 
                              class="w-full border border-gray-300 rounded-lg p-3"
                              placeholder="Catatan tambahan..."></textarea>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-300">
                        <i class="fas fa-save mr-2"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Tabel Riwayat -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold">Riwayat Data Kesehatan</h2>
            </div>
            
            <?php if(!empty($health_records_data)): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">Tanggal</th>
                            <th class="p-4 text-left">Tekanan Darah</th>
                            <th class="p-4 text-left">Gula Darah</th>
                            <th class="p-4 text-left">Detak Jantung</th>
                            <th class="p-4 text-left">Berat Badan</th>
                            <th class="p-4 text-left">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($health_records_data as $record): ?>
                        <tr class="border-b hover:bg-gray-50 transition-colors duration-200">
                            <td class="p-4">
                                <?php echo date('d M Y', strtotime($record['record_date'])); ?>
                            </td>
                            <td class="p-4">
                                <?php if(!empty($record['blood_pressure'])): 
                                    $bp = explode('/', $record['blood_pressure']);
                                    $text_color = 'text-gray-800';
                                    if (count($bp) == 2) {
                                        $systolic = intval($bp[0]);
                                        $diastolic = intval($bp[1]);
                                        if ($systolic > 140 || $diastolic > 90) {
                                            $text_color = 'text-red-600';
                                        } elseif ($systolic >= 120 || $diastolic >= 80) {
                                            $text_color = 'text-yellow-600';
                                        } else {
                                            $text_color = 'text-green-600';
                                        }
                                    }
                                ?>
                                <span class="font-bold <?php echo $text_color; ?>">
                                    <?php echo htmlspecialchars($record['blood_pressure']); ?>
                                </span>
                                <?php else: ?>
                                <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <?php if(!empty($record['blood_sugar'])): 
                                    $text_color = 'text-gray-800';
                                    if ($record['blood_sugar'] > 140) {
                                        $text_color = 'text-red-600';
                                    } elseif ($record['blood_sugar'] >= 100) {
                                        $text_color = 'text-yellow-600';
                                    } else {
                                        $text_color = 'text-green-600';
                                    }
                                ?>
                                <span class="font-bold <?php echo $text_color; ?>">
                                    <?php echo htmlspecialchars($record['blood_sugar']); ?> mg/dL
                                </span>
                                <?php else: ?>
                                <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <?php if(!empty($record['heart_rate'])): 
                                    $text_color = 'text-gray-800';
                                    if ($record['heart_rate'] > 100 || $record['heart_rate'] < 60) {
                                        $text_color = 'text-red-600';
                                    } elseif ($record['heart_rate'] > 90 || $record['heart_rate'] < 70) {
                                        $text_color = 'text-yellow-600';
                                    } else {
                                        $text_color = 'text-green-600';
                                    }
                                ?>
                                <span class="font-bold <?php echo $text_color; ?>">
                                    <?php echo htmlspecialchars($record['heart_rate']); ?> BPM
                                </span>
                                <?php else: ?>
                                <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <?php echo !empty($record['weight']) ? htmlspecialchars($record['weight']) . ' kg' : '<span class="text-gray-400">-</span>'; ?>
                            </td>
                            <td class="p-4 text-sm text-gray-600 max-w-xs">
                                <?php echo !empty($record['notes']) ? htmlspecialchars($record['notes']) : '<span class="text-gray-400">-</span>'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada data kesehatan</h3>
                <p class="text-gray-600 mb-6">Mulai catat kesehatan Anda di form di atas</p>
                <a href="#form-input" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                    Catat Sekarang
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Prepare data for charts
        const dates = <?php echo json_encode($dates); ?>;
        const systolic = <?php echo json_encode($systolic); ?>;
        const diastolic = <?php echo json_encode($diastolic); ?>;
        const bloodSugar = <?php echo json_encode($blood_sugar); ?>;
        
        // Filter out null values for better chart display
        const filteredSystolic = systolic.map(val => val === null ? null : val);
        const filteredDiastolic = diastolic.map(val => val === null ? null : val);
        const filteredBloodSugar = bloodSugar.map(val => val === null ? null : val);
        
        // Blood Pressure Chart
        document.addEventListener('DOMContentLoaded', function() {
            const bpCtx = document.getElementById('bloodPressureChart');
            if (bpCtx) {
                new Chart(bpCtx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [
                            {
                                label: 'Sistolik (atas)',
                                data: filteredSystolic,
                                borderColor: '#ef4444',
                                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                                borderWidth: 2,
                                pointBackgroundColor: '#ef4444',
                                pointRadius: 4,
                                tension: 0.3,
                                fill: true
                            },
                            {
                                label: 'Diastolik (bawah)',
                                data: filteredDiastolic,
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 2,
                                pointBackgroundColor: '#3b82f6',
                                pointRadius: 4,
                                tension: 0.3,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                }
                            },
                            y: {
                                beginAtZero: false,
                                title: {
                                    display: true,
                                    text: 'mmHg',
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                },
                                ticks: {
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        }
                    }
                });
            }
            
            // Blood Sugar Chart
            const bsCtx = document.getElementById('bloodSugarChart');
            if (bsCtx) {
                new Chart(bsCtx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Gula Darah',
                            data: filteredBloodSugar,
                            borderColor: '#8b5cf6',
                            backgroundColor: 'rgba(139, 92, 246, 0.1)',
                            borderWidth: 2,
                            pointBackgroundColor: '#8b5cf6',
                            pointRadius: 4,
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                }
                            },
                            y: {
                                beginAtZero: false,
                                title: {
                                    display: true,
                                    text: 'mg/dL',
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                },
                                ticks: {
                                    font: {
                                        family: 'Poppins, sans-serif'
                                    }
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'nearest'
                        }
                    }
                });
            }
        });
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const bloodPressure = document.querySelector('input[name="blood_pressure"]').value;
            
            if (bloodPressure && !/^\d{2,3}\/\d{2,3}$/.test(bloodPressure)) {
                e.preventDefault();
                alert('Format tekanan darah tidak valid. Gunakan format seperti 120/80');
                return false;
            }
            
            return true;
        });
        
        // Smooth scroll to form
        document.querySelectorAll('a[href="#form-input"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector('.bg-white.rounded-xl.shadow-md.p-6.mb-8').scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>