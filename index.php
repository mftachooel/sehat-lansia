<?php
require_once 'config.php';
requireLogout();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sehat Lansia - Kesehatan dan Konsultasi Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        }
        .whatsapp-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }
    </style>
</head>
<body class="font-sans">
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20kesehatan" 
       target="_blank"
       class="whatsapp-btn bg-green-500 hover:bg-green-600 text-white w-16 h-16 rounded-full flex items-center justify-center shadow-lg">
        <i class="fab fa-whatsapp text-2xl"></i>
    </a>

    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-heartbeat text-white text-xl"></i>
                    </div>
                    <a href="index.php" class="text-2xl font-bold text-gray-800">Sehat<span class="text-blue-600">Lansia</span></a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="#layanan" class="text-gray-700 hover:text-blue-600">Layanan</a>
                    <a href="#produk" class="text-gray-700 hover:text-blue-600">Produk</a>
                    <a href="login.php" class="text-gray-700 hover:text-blue-600">Masuk</a>
                    <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-bg text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Konsultasi Kesehatan dengan <span class="text-yellow-300"><?php echo DOCTOR_NAME; ?></span></h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Dapatkan layanan konsultasi via WhatsApp langsung dengan dokter spesialis lansia. Beli obat kebutuhan Anda dengan mudah!</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20kesehatan" 
                   target="_blank"
                   class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg font-bold text-lg flex items-center justify-center">
                    <i class="fab fa-whatsapp mr-2"></i> Konsultasi via WhatsApp
                </a>
                <a href="products.php" 
                   class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-bold text-lg">
                    <i class="fas fa-pills mr-2"></i> Beli Obat
                </a>
            </div>
            
            <div class="flex items-center justify-center text-lg">
                <i class="fas fa-phone-alt mr-2"></i>
                <span class="font-bold"><?php echo DOCTOR_WHATSAPP; ?></span> - <?php echo DOCTOR_NAME; ?>
            </div>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="layanan" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Layanan Kami</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-whatsapp text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Konsultasi WhatsApp</h3>
                    <p class="text-gray-600">Konsultasi langsung via WhatsApp dengan dokter spesialis lansia</p>
                    <a href="consultation.php" class="inline-block mt-4 text-blue-600 font-medium">Pelajari lebih lanjut →</a>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shopping-cart text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Beli Obat Online</h3>
                    <p class="text-gray-600">Beli obat, vitamin, dan alat kesehatan dengan harga terbaik</p>
                    <a href="products.php" class="inline-block mt-4 text-blue-600 font-medium">Lihat produk →</a>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-medical text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Rekam Medis Digital</h3>
                    <p class="text-gray-600">Simpan dan pantau riwayat kesehatan Anda secara digital</p>
                    <a href="register.php" class="inline-block mt-4 text-blue-600 font-medium">Daftar sekarang →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section id="produk" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Produk Unggulan</h2>
            
            <?php
            // Ambil 6 produk dari database
            $conn = mysqli_connect('localhost', 'root', '', 'db_sehat_lansia');
            $query = "SELECT * FROM products WHERE is_active = TRUE LIMIT 6";
            $result = mysqli_query($conn, $query);
            ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php while($product = mysqli_fetch_assoc($result)): 
                    $discount = $product['discount_price'] ? round((($product['price'] - $product['discount_price']) / $product['price']) * 100) : 0;
                ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <?php if($discount > 0): ?>
                    <div class="bg-red-500 text-white px-3 py-1 absolute m-2 rounded-full text-sm">
                        -<?php echo $discount; ?>%
                    </div>
                    <?php endif; ?>
                    
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        <i class="fas fa-pills text-4xl text-gray-400"></i>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="font-bold text-lg mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-gray-600 text-sm mb-4"><?php echo substr($product['description'], 0, 80); ?>...</p>
                        
                        <div class="flex justify-between items-center">
                            <div>
                                <?php if($product['discount_price']): ?>
                                <span class="text-lg font-bold text-gray-800">Rp <?php echo number_format($product['discount_price']); ?></span>
                                <span class="text-sm text-gray-500 line-through ml-2">Rp <?php echo number_format($product['price']); ?></span>
                                <?php else: ?>
                                <span class="text-lg font-bold text-gray-800">Rp <?php echo number_format($product['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="products.php#product-<?php echo $product['id']; ?>" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php mysqli_close($conn); ?>
            </div>
            
            <div class="text-center mt-8">
                <a href="products.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Konsultasi -->
    <section class="py-20 bg-gradient-to-r from-green-500 to-green-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Butuh Konsultasi Kesehatan?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Konsultasikan keluhan kesehatan Anda langsung dengan <?php echo DOCTOR_NAME; ?> via WhatsApp. Gratis untuk pertanyaan pertama!</p>
            
            <a href="https://wa.me/<?php echo DOCTOR_WHATSAPP; ?>?text=Halo%20<?php echo DOCTOR_NAME; ?>%2C%20saya%20ingin%20konsultasi%20kesehatan" 
               target="_blank"
               class="bg-white text-green-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-bold text-lg inline-flex items-center">
                <i class="fab fa-whatsapp mr-2 text-xl"></i> Chat Sekarang di WhatsApp
            </a>
            
            <div class="mt-6 text-green-100">
                <i class="fas fa-clock mr-2"></i> Layanan 24 Jam | 
                <i class="fas fa-user-md ml-4 mr-2"></i> Dokter Spesialis Lansia
            </div>
        </div>
    </section>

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
                    <p class="text-gray-400">Layanan kesehatan online untuk lansia dengan konsultasi dokter via WhatsApp.</p>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Kontak Dokter</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fab fa-whatsapp text-green-400 mr-2"></i>
                            <span><?php echo DOCTOR_WHATSAPP; ?></span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-user-md text-blue-400 mr-2"></i>
                            <span><?php echo DOCTOR_NAME; ?></span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-yellow-400 mr-2"></i>
                            <span>24 Jam</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="products.php" class="text-gray-400 hover:text-white">Produk Obat</a></li>
                        <li><a href="consultation.php" class="text-gray-400 hover:text-white">Konsultasi</a></li>
                        <li><a href="register.php" class="text-gray-400 hover:text-white">Daftar</a></li>
                        <li><a href="login.php" class="text-gray-400 hover:text-white">Masuk</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Setup</h4>
                    <ul class="space-y-2">
                        <li><a href="setup.php" class="text-gray-400 hover:text-white">Setup Database</a></li>
                        <li><a href="index.php" class="text-gray-400 hover:text-white">Halaman Utama</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> Sehat Lansia. Konsultasi dengan <?php echo DOCTOR_NAME; ?>.</p>
            </div>
        </div>
    </footer>
</body>
</html>