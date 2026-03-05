<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Dokter - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .doctor-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .consultation-option:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20kesehatan" 
       target="_blank"
       class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg z-50">
        <i class="fab fa-whatsapp text-2xl"></i>
    </a>

    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-gray-800">Sehat<span class="text-blue-600">Lansia</span></a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-blue-600">Beranda</a>
                    <a href="products.php" class="text-gray-700 hover:text-blue-600">Produk</a>
                    <a href="#dokter" class="text-blue-600 font-medium">Konsultasi</a>
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-blue-600">Masuk</a>
                        <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-4">👨‍⚕️ Konsultasi dengan <?php echo DOCTOR_NAME; ?></h1>
            <p class="text-xl mb-8">Konsultasi kesehatan langsung via WhatsApp dengan dokter spesialis lansia</p>
            
            <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20kesehatan" 
               target="_blank"
               class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-bold text-lg inline-flex items-center">
                <i class="fab fa-whatsapp mr-2 text-xl"></i> Mulai Konsultasi Sekarang
            </a>
            
            <div class="mt-6 text-blue-100">
                <i class="fas fa-bolt mr-1"></i> Respon Cepat | 
                <i class="fas fa-comment-medical ml-4 mr-1"></i> Gratis Pertanyaan Pertama |
                <i class="fas fa-clock ml-4 mr-1"></i> 24 Jam
            </div>
        </div>
    </div>

    <!-- Doctor Profile -->
    <section id="dokter" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden doctor-card">
                    <div class="md:flex">
                        <div class="md:w-1/3 bg-blue-50 flex items-center justify-center p-8">
                            <div class="text-center">
                                <div class="w-48 h-48 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <i class="fas fa-user-md text-blue-600 text-6xl"></i>
                                </div>
                                <div class="text-3xl font-bold text-blue-600"><?php echo DOCTOR_NAME; ?></div>
                                <div class="text-gray-600 mt-2">Dokter Spesialis Lansia</div>
                            </div>
                        </div>
                        
                        <div class="md:w-2/3 p-8">
                            <h2 class="text-2xl font-bold mb-6">Profil Dokter</h2>
                            
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <i class="fas fa-graduation-cap text-blue-600 mt-1 mr-3"></i>
                                    <div>
                                        <h3 class="font-bold">Pendidikan & Spesialisasi</h3>
                                        <p class="text-gray-600">Spesialis Penyakit Dalam, Konsultan Geriatri (Lansia), 15+ tahun pengalaman menangani pasien lansia.</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <i class="fas fa-stethoscope text-blue-600 mt-1 mr-3"></i>
                                    <div>
                                        <h3 class="font-bold">Bidang Keahlian</h3>
                                        <p class="text-gray-600">Hipertensi, Diabetes, Kolesterol, Osteoporosis, Gangguan Memori, Masalah Tidur pada Lansia, Manajemen Obat Multiple.</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <i class="fas fa-clock text-blue-600 mt-1 mr-3"></i>
                                    <div>
                                        <h3 class="font-bold">Jam Praktik</h3>
                                        <p class="text-gray-600">Konsultasi Online: 24 Jam via WhatsApp. Respon dalam 1-2 jam (maksimal 6 jam).</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start">
                                    <i class="fas fa-award text-blue-600 mt-1 mr-3"></i>
                                    <div>
                                        <h3 class="font-bold">Layanan</h3>
                                        <p class="text-gray-600">Konsultasi kesehatan, Resep obat, Monitoring kondisi, Edukasi kesehatan lansia, Rekomendasi pemeriksaan.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20kesehatan" 
                                   target="_blank"
                                   class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-bold inline-flex items-center">
                                    <i class="fab fa-whatsapp mr-2"></i> Konsultasi via WhatsApp
                                </a>
                                <span class="ml-4 text-gray-600">
                                    <i class="fas fa-phone-alt mr-1"></i> <?php echo DOCTOR_WHATSAPP; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Consultation Options -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Pilihan Layanan Konsultasi</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Option 1: Gratis -->
                <div class="bg-white rounded-xl shadow p-8 text-center consultation-option cursor-pointer" 
                     onclick="startConsultation('gratis')">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-comment-medical text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Konsultasi Gratis</h3>
                    <div class="text-3xl font-bold text-green-600 mb-2">FREE</div>
                    <ul class="text-gray-600 space-y-2 mb-6">
                        <li>✓ 1 Pertanyaan pertama</li>
                        <li>✓ Saran umum</li>
                        <li>✓ Respon dalam 6 jam</li>
                        <li>✓ Max. 3 pesan</li>
                    </ul>
                    <div class="text-sm text-gray-500">Cocok untuk pertanyaan singkat</div>
                </div>
                
                <!-- Option 2: Standar -->
                <div class="bg-white rounded-xl shadow p-8 text-center consultation-option cursor-pointer border-2 border-blue-500"
                     onclick="startConsultation('standar')">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-user-md text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Konsultasi Standar</h3>
                    <div class="text-3xl font-bold text-blue-600 mb-2">Rp 25.000</div>
                    <ul class="text-gray-600 space-y-2 mb-6">
                        <li>✓ Konsultasi 30 menit</li>
                        <li>✓ Resep obat (jika perlu)</li>
                        <li>✓ Respon dalam 2 jam</li>
                        <li>✓ Saran pemeriksaan</li>
                        <li>✓ Follow-up 1x</li>
                    </ul>
                    <div class="text-sm text-gray-500">Paling populer</div>
                </div>
                
                <!-- Option 3: Premium -->
                <div class="bg-white rounded-xl shadow p-8 text-center consultation-option cursor-pointer"
                     onclick="startConsultation('premium')">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-star text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Konsultasi Premium</h3>
                    <div class="text-3xl font-bold text-purple-600 mb-2">Rp 50.000</div>
                    <ul class="text-gray-600 space-y-2 mb-6">
                        <li>✓ Konsultasi 60 menit</li>
                        <li>✓ Resep + penjelasan detail</li>
                        <li>✓ Respon dalam 1 jam</li>
                        <li>✓ Analisis rekam medis</li>
                        <li>✓ Follow-up 3x dalam 1 minggu</li>
                    </ul>
                    <div class="text-sm text-gray-500">Untuk kondisi kompleks</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Consult -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Cara Konsultasi</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 max-w-6xl mx-auto">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-blue-600">1</span>
                    </div>
                    <h3 class="font-bold mb-2">Klik Tombol WhatsApp</h3>
                    <p class="text-gray-600">Klik tombol hijau di pojok kanan bawah atau tombol "Konsultasi" di halaman ini</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-blue-600">2</span>
                    </div>
                    <h3 class="font-bold mb-2">Sampaikan Keluhan</h3>
                    <p class="text-gray-600">Jelaskan keluhan, gejala, dan riwayat kesehatan Anda secara detail</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-blue-600">3</span>
                    </div>
                    <h3 class="font-bold mb-2">Dapatkan Respon Dokter</h3>
                    <p class="text-gray-600">Dokter akan merespon dengan diagnosis, saran, dan resep jika diperlukan</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-blue-600">4</span>
                    </div>
                    <h3 class="font-bold mb-2">Ikuti Instruksi</h3>
                    <p class="text-gray-600">Ikuti saran dokter dan beli obat yang direkomendasikan jika diperlukan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Common Questions -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-4xl">
            <h2 class="text-3xl font-bold text-center mb-12">Pertanyaan yang Sering Diajukan</h2>
            
            <div class="space-y-4">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold text-lg mb-2">1. Apakah konsultasi benar-benar gratis?</h3>
                    <p class="text-gray-600">Ya, pertanyaan pertama gratis dengan batasan maksimal 3 pesan. Untuk konsultasi lebih mendalam, tersedia paket berbayar mulai Rp 25.000.</p>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold text-lg mb-2">2. Berapa lama waktu tunggu respon dokter?</h3>
                    <p class="text-gray-600">Dokter merespon dalam 1-6 jam tergantung paket yang dipilih. Untuk kondisi darurat, disarankan ke rumah sakit terdekat.</p>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold text-lg mb-2">3. Bagaimana cara membayar konsultasi berbayar?</h3>
                    <p class="text-gray-600">Pembayaran via transfer bank atau e-wallet yang akan diinformasikan oleh dokter setelah konsultasi gratis.</p>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-bold text-lg mb-2">4. Apakah bisa dapat resep obat?</h3>
                    <p class="text-gray-600">Ya, dokter akan memberikan resep obat jika diperlukan. Anda bisa membeli obat sesuai resep di halaman produk kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-green-500 to-green-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Jangan Tunda Kesehatan Anda!</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Konsultasikan sekarang juga dengan <?php echo DOCTOR_NAME; ?>. Gratis untuk pertanyaan pertama.</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20gratis%20pertanyaan%20pertama" 
                   target="_blank"
                   class="bg-white text-green-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-bold text-lg">
                    <i class="fab fa-whatsapp mr-2"></i> Konsultasi Gratis
                </a>
                
                <a href="products.php" 
                   class="bg-transparent border-2 border-white hover:bg-white/10 px-8 py-3 rounded-lg font-bold text-lg">
                    <i class="fas fa-pills mr-2"></i> Lihat Produk Obat
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-lg font-bold mb-2"><?php echo DOCTOR_NAME; ?></p>
            <p class="mb-4">Dokter Spesialis Lansia</p>
            <div class="mb-4">
                <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>" 
                   class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <i class="fab fa-whatsapp mr-2"></i> WhatsApp: <?php echo DOCTOR_WHATSAPP; ?>
                </a>
            </div>
            <p class="text-gray-400">&copy; <?php echo date('Y'); ?> Sehat Lansia. Layanan konsultasi kesehatan online.</p>
        </div>
    </footer>

    <script>
        // Start Consultation Function
        function startConsultation(type) {
            let packageName, price, features;
            
            switch(type) {
                case 'gratis':
                    packageName = 'Konsultasi Gratis';
                    price = 'GRATIS';
                    features = '1 pertanyaan pertama, respon 6 jam, max 3 pesan';
                    break;
                case 'standar':
                    packageName = 'Konsultasi Standar';
                    price = 'Rp 25.000';
                    features = '30 menit, resep obat, respon 2 jam, follow-up 1x';
                    break;
                case 'premium':
                    packageName = 'Konsultasi Premium';
                    price = 'Rp 50.000';
                    features = '60 menit, analisis detail, respon 1 jam, follow-up 3x';
                    break;
            }
            
            const message = `Halo <?php echo DOCTOR_NAME; ?>, saya ingin melakukan:\n\n*${packageName}*\n\n${price}\n\n${features}\n\nSaya ingin konsultasi tentang: [JELASKAN KELUHAN ANDA DI SINI]`;
            
            if(confirm(`Anda akan memulai:\n\n${packageName}\n${price}\n\n${features}\n\nKlik "OK" untuk melanjutkan ke WhatsApp.`)) {
                const whatsappUrl = `https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank');
            }
        }
        
        // Quick Consultation Templates
        function quickConsult(template) {
            let message;
            
            switch(template) {
                case 'umum':
                    message = `Halo <?php echo DOCTOR_NAME; ?>, saya ingin konsultasi tentang:\n\n1. Keluhan utama:\n2. Sudah berapa lama:\n3. Gejala lain yang dirasakan:\n4. Riwayat penyakit:\n5. Obat yang sedang dikonsumsi:`;
                    break;
                case 'obat':
                    message = `Halo <?php echo DOCTOR_NAME; ?>, saya ingin konsultasi tentang obat:\n\n1. Nama obat yang ingin ditanyakan:\n2. Kondisi saya:\n3. Usia:\n4. Alergi obat (jika ada):\n5. Pertanyaan khusus:`;
                    break;
                case 'darurat':
                    message = `Halo <?php echo DOCTOR_NAME; ?>, saya perlu konsultasi darurat tentang:\n\n[DESKRIPSI KONDISI DARURAT]\n\nMohon respon secepatnya.`;
                    break;
            }
            
            const whatsappUrl = `https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }
    </script>
</body>
</html>