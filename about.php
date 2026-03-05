<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-heartbeat text-blue-600 mr-2"></i>
                        Sehat<span class="text-blue-600">Lansia</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-blue-600">Beranda</a>
                    <a href="products.php" class="text-gray-700 hover:text-blue-600">Obat</a>
                    <a href="consultation.php" class="text-gray-700 hover:text-blue-600">Konsultasi</a>
                    <a href="about.php" class="text-blue-600 font-bold">Tentang</a>
                    <a href="contact.php" class="text-gray-700 hover:text-blue-600">Kontak</a>
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-blue-600">Masuk</a>
                        <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-6">Tentang Sehat Lansia</h1>
            <p class="text-xl max-w-3xl mx-auto">Platform kesehatan online pertama di Indonesia yang khusus melayani kebutuhan kesehatan lansia dengan layanan konsultasi dokter via WhatsApp.</p>
        </div>
    </div>

    <!-- About Content -->
    <div class="container mx-auto px-4 py-16">
        <!-- Our Story -->
        <div class="max-w-4xl mx-auto mb-16">
            <h2 class="text-3xl font-bold mb-8 text-center">📖 Kisah Kami</h2>
            <div class="bg-white rounded-xl shadow-lg p-8">
                <p class="text-gray-700 text-lg mb-6">
                    <strong>Sehat Lansia</strong> didirikan pada tahun 2023 dengan misi untuk memberikan akses kesehatan yang mudah, terjangkau, dan berkualitas bagi masyarakat lansia Indonesia.
                </p>
                
                <p class="text-gray-700 mb-6">
                    Berawal dari keprihatinan terhadap kesulitan lansia dalam mengakses layanan kesehatan konvensional (antre panjang, transportasi sulit, biaya tinggi), kami menciptakan platform digital yang memungkinkan lansia berkonsultasi dengan dokter spesialis langsung dari rumah.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-600 mb-2">5,000+</div>
                        <div class="text-gray-700">Lansia Terdaftar</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-green-600 mb-2">50+</div>
                        <div class="text-gray-700">Dokter Mitra</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-purple-600 mb-2">24/7</div>
                        <div class="text-gray-700">Layanan Konsultasi</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Our Mission -->
        <div class="max-w-4xl mx-auto mb-16">
            <h2 class="text-3xl font-bold mb-8 text-center">🎯 Misi & Visi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-blue-50 rounded-xl p-8">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-bullseye text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Misi Kami</h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            Memberikan akses kesehatan digital yang mudah bagi lansia
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            Menyediakan obat-obatan berkualitas dengan harga terjangkau
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            Edukasi kesehatan preventif untuk lansia
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                            Membangun komunitas lansia yang sehat dan aktif
                        </li>
                    </ul>
                </div>
                
                <div class="bg-purple-50 rounded-xl p-8">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Visi Kami</h3>
                    <p class="text-gray-700 mb-4">
                        Menjadi platform kesehatan digital nomor 1 untuk lansia di Indonesia, dengan jangkauan nasional dan layanan lengkap dari konsultasi hingga pengiriman obat ke rumah.
                    </p>
                    <p class="text-gray-700">
                        Pada tahun 2025, kami bercita-cita dapat melayani 100,000 lansia di seluruh Indonesia.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Our Team -->
        <div class="max-w-6xl mx-auto mb-16">
            <h2 class="text-3xl font-bold mb-8 text-center">👥 Tim Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Dokter -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-green-100 flex items-center justify-center">
                        <i class="fas fa-user-md text-green-600 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">dr. Tachul</h3>
                        <p class="text-green-600 font-medium mb-2">Dokter Spesialis Lansia</p>
                        <p class="text-gray-600 text-sm">15+ tahun pengalaman menangani pasien lansia. Spesialis penyakit dalam dan geriatri.</p>
                        <div class="mt-4 flex items-center">
                            <i class="fab fa-whatsapp text-green-500 mr-2"></i>
                            <span class="text-sm">081216717725</span>
                        </div>
                    </div>
                </div>
                
                <!-- Admin -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-user-cog text-purple-600 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">Admin Sistem</h3>
                        <p class="text-purple-600 font-medium mb-2">Administrator</p>
                        <p class="text-gray-600 text-sm">Mengelola sistem, user, dan memastikan platform berjalan lancar 24/7.</p>
                        <div class="mt-4 flex items-center">
                            <i class="fas fa-envelope text-purple-500 mr-2"></i>
                            <span class="text-sm">admin@sehatlansia.com</span>
                        </div>
                    </div>
                </div>
                
                <!-- Apoteker -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-mortar-pestle text-blue-600 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">Apt. Sari Dewi</h3>
                        <p class="text-blue-600 font-medium mb-2">Apoteker</p>
                        <p class="text-gray-600 text-sm">Bertanggung jawab atas kualitas obat dan informasi penggunaan obat yang benar.</p>
                        <div class="mt-4 flex items-center">
                            <i class="fas fa-graduation-cap text-blue-500 mr-2"></i>
                            <span class="text-sm">S1 Farmasi UI</span>
                        </div>
                    </div>
                </div>
                
                <!-- Support -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-headset text-yellow-600 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">Customer Support</h3>
                        <p class="text-yellow-600 font-medium mb-2">Tim Dukungan</p>
                        <p class="text-gray-600 text-sm">Siap membantu Anda 24 jam via WhatsApp, telepon, dan chat.</p>
                        <div class="mt-4 flex items-center">
                            <i class="fas fa-phone text-yellow-500 mr-2"></i>
                            <span class="text-sm">(021) 1234-5678</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Services -->
        <div class="max-w-6xl mx-auto mb-16">
            <h2 class="text-3xl font-bold mb-8 text-center">💼 Layanan Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fab fa-whatsapp text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Konsultasi WhatsApp</h3>
                    <p class="text-gray-600">Konsultasi langsung dengan dokter via WhatsApp. Respon cepat, privasi terjaga.</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-pills text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Apotek Online</h3>
                    <p class="text-gray-600">Obat lengkap dengan deskripsi, dosis, dan pengiriman ke rumah.</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-file-medical text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Rekam Medis Digital</h3>
                    <p class="text-gray-600">Simpan dan pantau riwayat kesehatan Anda secara online.</p>
                </div>
            </div>
        </div>
        
        <!-- CTA -->
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-6">Bergabunglah dengan Kami</h2>
            <p class="text-gray-700 text-lg mb-8">Mulai perjalanan kesehatan digital Anda bersama Sehat Lansia. Gratis pendaftaran, konsultasi pertama gratis!</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-bold text-lg">
                    Daftar Sekarang
                </a>
                <a href="contact.php" class="bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-8 py-3 rounded-lg font-bold text-lg">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-heartbeat text-white"></i>
                        </div>
                        <div class="text-xl font-bold">Sehat<span class="text-blue-400">Lansia</span></div>
                    </div>
                    <p class="text-gray-400">Platform kesehatan digital untuk lansia Indonesia. Konsultasi dokter via WhatsApp 24 jam.</p>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="consultation.php" class="text-gray-400 hover:text-white">Konsultasi Dokter</a></li>
                        <li><a href="products.php" class="text-gray-400 hover:text-white">Beli Obat</a></li>
                        <li><a href="medical_records.php" class="text-gray-400 hover:text-white">Rekam Medis</a></li>
                        <li><a href="appointments.php" class="text-gray-400 hover:text-white">Janji Temu</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Perusahaan</h4>
                    <ul class="space-y-2">
                        <li><a href="about.php" class="text-gray-400 hover:text-white">Tentang Kami</a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white">Kontak</a></li>
                        <li><a href="privacy.php" class="text-gray-400 hover:text-white">Kebijakan Privasi</a></li>
                        <li><a href="terms.php" class="text-gray-400 hover:text-white">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Kontak</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-green-400 mr-2"></i>
                            <span>081216717725 (dr. Tachul)</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-blue-400 mr-2"></i>
                            <span>(021) 1234-5678</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-yellow-400 mr-2"></i>
                            <span>info@sehatlansia.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt text-red-400 mr-2"></i>
                            <span>Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Sehat Lansia. Semua hak dilindungi.</p>
                <p class="mt-2">Dibuat dengan <i class="fas fa-heart text-red-500"></i> untuk lansia Indonesia</p>
            </div>
        </div>
    </footer>
</body>
</html>