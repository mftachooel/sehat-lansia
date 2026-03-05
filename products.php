<?php
require_once 'config.php';

// WhatsApp Doctor
$doctor_whatsapp = "081216717725";
$doctor_name = "dr. Tachul";

// Handle search
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💊 Apotek Online - Sehat Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .product-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .product-card:hover {
            transform: translateY(-10px);
            border-color: #3b82f6;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .category-btn.active {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            color: white;
        }
        .prescription-badge {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo $doctor_whatsapp; ?>?text=Halo%20<?php echo urlencode($doctor_name); ?>%2C%20saya%20ingin%20konsultasi%20tentang%20obat" 
       target="_blank"
       class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white w-16 h-16 rounded-full flex items-center justify-center shadow-xl z-50">
        <i class="fab fa-whatsapp text-3xl"></i>
    </a>

    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-40">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-heartbeat text-blue-600 mr-2"></i>
                        Apotek<span class="text-blue-600">Lansia</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="index.php" class="text-gray-700 hover:text-blue-600">Beranda</a>
                    <a href="products.php" class="text-blue-600 font-bold border-b-2 border-blue-600">Obat</a>
                    <a href="consultation.php" class="text-gray-700 hover:text-blue-600">Konsultasi</a>
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 hover:text-blue-600">Masuk</a>
                        <a href="register.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                            Daftar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold mb-4">💊 Apotek Online Sehat Lansia</h1>
            <p class="text-xl mb-8">Obat lengkap dengan deskripsi, dosis, dan belanja langsung via WhatsApp</p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto">
                <form method="GET" action="" class="flex">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Cari obat (contoh: Paracetamol, Vitamin C, dll)..."
                           class="flex-grow px-6 py-4 rounded-l-lg text-gray-800 focus:outline-none">
                    <button type="submit" 
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-4 rounded-r-lg font-bold">
                        <i class="fas fa-search mr-2"></i> Cari
                    </button>
                </form>
            </div>
            
            <!-- Quick Info -->
            <div class="flex justify-center mt-6 space-x-6 text-sm">
                <div class="flex items-center">
                    <i class="fas fa-shipping-fast mr-2"></i> Gratis Ongkir
                </div>
                <div class="flex items-center">
                    <i class="fas fa-clock mr-2"></i> 24 Jam
                </div>
                <div class="flex items-center">
                    <i class="fas fa-user-md mr-2"></i> Konsultasi Dokter
                </div>
                <div class="flex items-center">
                    <i class="fas fa-prescription mr-2"></i> Resep Online
                </div>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-wrap gap-2 justify-center mb-6">
            <a href="?category=all" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'all' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                Semua Obat
            </a>
            <a href="?category=demam" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'demam' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                <i class="fas fa-temperature-high mr-1"></i> Demam & Nyeri
            </a>
            <a href="?category=vitamin" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'vitamin' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                <i class="fas fa-apple-alt mr-1"></i> Vitamin
            </a>
            <a href="?category=jantung" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'jantung' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                <i class="fas fa-heart mr-1"></i> Jantung & Darah
            </a>
            <a href="?category=diabetes" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'diabetes' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                <i class="fas fa-syringe mr-1"></i> Diabetes
            </a>
            <a href="?category=alat" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'alat' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                <i class="fas fa-stethoscope mr-1"></i> Alat Kesehatan
            </a>
            <a href="?category=herbal" class="category-btn px-4 py-2 rounded-full <?php echo $category == 'herbal' ? 'active bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'; ?>">
                <i class="fas fa-leaf mr-1"></i> Herbal
            </a>
        </div>
        
        <!-- Cart Summary (if logged in) -->
        <?php if(isLoggedIn()): ?>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <i class="fas fa-shopping-cart text-blue-600 mr-2"></i>
                    <span class="font-bold">Keranjang Belanja</span>
                    <span class="text-gray-600 ml-2">(0 item)</span>
                </div>
                <a href="https://wa.me/<?php echo $doctor_whatsapp; ?>?text=Halo%20<?php echo urlencode($doctor_name); ?>%2C%20saya%20ingin%20bertanya%20tentang%20pemesanan%20obat" 
                   target="_blank"
                   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                    <i class="fab fa-whatsapp mr-1"></i> Tanya Dokter
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Products Grid -->
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold mb-8">
            <i class="fas fa-pills text-blue-600 mr-2"></i>
            Daftar Obat & Produk Kesehatan
        </h2>
        
        <!-- Products Data -->
        <?php
        // Array produk obat lengkap (20+ produk)
        $products = [
            // DEMAM & NYERI
            [
                'id' => 1,
                'name' => 'PARACETAMOL 500mg',
                'brand' => 'Panadol',
                'category' => 'demam',
                'price' => 15000,
                'discount' => 12000,
                'stock' => 85,
                'description' => 'Obat penurun demam dan pereda nyeri ringan sampai sedang seperti sakit kepala, sakit gigi, dan nyeri haid. Aman untuk lambung.',
                'indications' => 'Demam, sakit kepala, sakit gigi, nyeri otot, nyeri haid, nyeri sendi ringan',
                'dosage' => '1 tablet 3-4 kali sehari',
                'side_effects' => 'Mual, ruam kulit (jarang terjadi)',
                'warning' => 'Jangan melebihi dosis maksimal 4000mg/hari. Hati-hati pada pasien gangguan hati.',
                'prescription' => false,
                'image_color' => 'bg-red-100',
                'icon' => 'fas fa-temperature-high'
            ],
            [
                'id' => 2,
                'name' => 'IBUPROFEN 400mg',
                'brand' => 'Proris',
                'category' => 'demam',
                'price' => 25000,
                'discount' => 20000,
                'stock' => 60,
                'description' => 'Antiinflamasi nonsteroid untuk nyeri dan peradangan. Lebih kuat dari paracetamol untuk nyeri sendi dan otot.',
                'indications' => 'Nyeri sendi (arthritis), sakit gigi berat, nyeri otot, demam tinggi',
                'dosage' => '1 tablet 3 kali sehari setelah makan',
                'side_effects' => 'Gangguan lambung, pusing, gangguan ginjal jika berlebihan',
                'warning' => 'TIDAK untuk penderita maag/gastritis. Harus diminum setelah makan.',
                'prescription' => false,
                'image_color' => 'bg-orange-100',
                'icon' => 'fas fa-bone'
            ],
            [
                'id' => 3,
                'name' => 'MEFENAMAT ACID 500mg',
                'brand' => 'Ponstan',
                'category' => 'demam',
                'price' => 18000,
                'discount' => 15000,
                'stock' => 45,
                'description' => 'Obat antiinflamasi khusus untuk nyeri haid (dismenore) dan nyeri otot. Efektif untuk kram perut.',
                'indications' => 'Nyeri haid berat, kram perut, sakit kepala migrain',
                'dosage' => '1 tablet saat nyeri, maksimal 3 tablet/hari',
                'side_effects' => 'Mual, diare, gangguan lambung',
                'warning' => 'Hanya untuk nyeri akut, tidak untuk penggunaan jangka panjang',
                'prescription' => true,
                'image_color' => 'bg-pink-100',
                'icon' => 'fas fa-female'
            ],
            
            // VITAMIN
            [
                'id' => 4,
                'name' => 'VITAMIN C 500mg',
                'brand' => 'Holisticare Ester C',
                'category' => 'vitamin',
                'price' => 35000,
                'discount' => 28000,
                'stock' => 120,
                'description' => 'Vitamin C dengan pH netral, lebih aman untuk lambung. Meningkatkan daya tahan tubuh dan antioksidan.',
                'indications' => 'Dayat tahan tubuh rendah, pemulihan sakit, kebutuhan vitamin C tambahan',
                'dosage' => '1 tablet sehari setelah makan',
                'side_effects' => 'Diare jika dosis berlebihan',
                'warning' => 'Aman untuk penderita maag karena pH netral',
                'prescription' => false,
                'image_color' => 'bg-yellow-100',
                'icon' => 'fas fa-apple-alt'
            ],
            [
                'id' => 5,
                'name' => 'VITAMIN D3 1000 IU',
                'brand' => 'Nature\'s Plus',
                'category' => 'vitamin',
                'price' => 45000,
                'discount' => 38000,
                'stock' => 75,
                'description' => 'Vitamin D3 dosis tinggi untuk kesehatan tulang dan imunitas. Penting untuk lansia dan kurang sinar matahari.',
                'indications' => 'Osteoporosis, daya tahan tubuh rendah, kurang sinar matahari, usia lanjut',
                'dosage' => '1 kapsul sehari',
                'side_effects' => 'Sangat jarang, mual ringan',
                'warning' => 'Periksa kadar vitamin D sebelum penggunaan dosis tinggi',
                'prescription' => false,
                'image_color' => 'bg-yellow-50',
                'icon' => 'fas fa-sun'
            ],
            [
                'id' => 6,
                'name' => 'CALCIUM + VITAMIN D',
                'brand' => 'Caltrate',
                'category' => 'vitamin',
                'price' => 65000,
                'discount' => 55000,
                'stock' => 90,
                'description' => 'Kalsium 600mg + Vitamin D untuk kesehatan tulang dan gigi. Mencegah osteoporosis pada lansia.',
                'indications' => 'Osteoporosis, patah tulang, kram otot, wanita menopause',
                'dosage' => '1 tablet 2 kali sehari',
                'side_effects' => 'Sembelit, kembung',
                'warning' => 'Minum banyak air, hindari bersamaan dengan obat lain',
                'prescription' => false,
                'image_color' => 'bg-white',
                'icon' => 'fas fa-bone'
            ],
            [
                'id' => 7,
                'name' => 'OMEGA-3 1000mg',
                'brand' => 'Blackmores',
                'category' => 'vitamin',
                'price' => 95000,
                'discount' => 85000,
                'stock' => 50,
                'description' => 'Asam lemak esensial EPA & DHA untuk kesehatan jantung, otak, dan sendi. Dari ikan laut dalam.',
                'indications' => 'Kolesterol tinggi, trigliserida tinggi, kesehatan jantung, daya ingat',
                'dosage' => '1-2 kapsul sehari setelah makan',
                'side_effects' => 'Sendawa ikan, gangguan pencernaan ringan',
                'warning' => 'Hentikan jika terjadi alergi',
                'prescription' => false,
                'image_color' => 'bg-blue-50',
                'icon' => 'fas fa-fish'
            ],
            
            // JANTUNG & DARAH
            [
                'id' => 8,
                'name' => 'AMLODIPINE 10mg',
                'brand' => 'Norvasc',
                'category' => 'jantung',
                'price' => 75000,
                'discount' => 65000,
                'stock' => 40,
                'description' => 'Obat tekanan darah tinggi golongan calcium channel blocker. Kerja panjang, cukup 1x sehari.',
                'indications' => 'Hipertensi (tekanan darah tinggi), angina',
                'dosage' => '1 tablet sehari pagi atau malam',
                'side_effects' => 'Bengkak kaki, pusing, sakit kepala',
                'warning' => 'BUTUH RESEP DOKTER. Pantau tekanan darah rutin.',
                'prescription' => true,
                'image_color' => 'bg-red-50',
                'icon' => 'fas fa-heartbeat'
            ],
            [
                'id' => 9,
                'name' => 'CAPTOPRIL 25mg',
                'brand' => 'Capoten',
                'category' => 'jantung',
                'price' => 55000,
                'discount' => 45000,
                'stock' => 55,
                'description' => 'Obat hipertensi golongan ACE inhibitor. Juga untuk gagal jantung. Kerja cepat.',
                'indications' => 'Hipertensi, gagal jantung, proteinuria',
                'dosage' => '½ - 1 tablet 2-3 kali sehari',
                'side_effects' => 'Batuk kering, pusing, ruam',
                'warning' => 'BUTUH RESEP DOKTER. Hentikan jika batuk berat.',
                'prescription' => true,
                'image_color' => 'bg-purple-50',
                'icon' => 'fas fa-prescription-bottle'
            ],
            [
                'id' => 10,
                'name' => 'SIMVASTATIN 20mg',
                'brand' => 'Zocor',
                'category' => 'jantung',
                'price' => 85000,
                'discount' => 75000,
                'stock' => 35,
                'description' => 'Obat penurun kolesterol LDL (kolesterol jahat). Untuk pencegahan stroke dan serangan jantung.',
                'indications' => 'Kolesterol tinggi, pencegahan stroke, penyakit jantung koroner',
                'dosage' => '1 tablet sehari malam hari',
                'side_effects' => 'Nyeri otot, gangguan hati (jarang)',
                'warning' => 'BUTUH RESEP DOKTER. Periksa fungsi hati rutin.',
                'prescription' => true,
                'image_color' => 'bg-green-50',
                'icon' => 'fas fa-chart-line'
            ],
            [
                'id' => 11,
                'name' => 'ASPIRIN 80mg',
                'brand' => 'Aspilets',
                'category' => 'jantung',
                'price' => 45000,
                'discount' => 35000,
                'stock' => 70,
                'description' => 'Aspirin dosis rendah untuk pengencer darah. Mencegah penggumpalan darah dan stroke.',
                'indications' => 'Pencegahan stroke, serangan jantung, pengencer darah',
                'dosage' => '1 tablet sehari setelah makan',
                'side_effects' => 'Perdarahan lambung, tukak lambung',
                'warning' => 'BUTUH RESEP DOKTER. Hati-hati penderita maag.',
                'prescription' => true,
                'image_color' => 'bg-gray-100',
                'icon' => 'fas fa-tint'
            ],
            
            // DIABETES
            [
                'id' => 12,
                'name' => 'METFORMIN 500mg',
                'brand' => 'Glucophage',
                'category' => 'diabetes',
                'price' => 65000,
                'discount' => 55000,
                'stock' => 65,
                'description' => 'Obat diabetes tipe 2 pertama. Menurunkan gula darah tanpa menyebabkan hipoglikemia berat.',
                'indications' => 'Diabetes melitus tipe 2, resistensi insulin',
                'dosage' => '1 tablet 2-3 kali sehari setelah makan',
                'side_effects' => 'Diare, mual, gangguan pencernaan',
                'warning' => 'BUTUH RESEP DOKTER. Hentikan jika gangguan ginjal.',
                'prescription' => true,
                'image_color' => 'bg-blue-100',
                'icon' => 'fas fa-syringe'
            ],
            [
                'id' => 13,
                'name' => 'GLIMEPIRIDE 2mg',
                'brand' => 'Amaryl',
                'category' => 'diabetes',
                'price' => 75000,
                'discount' => 65000,
                'stock' => 45,
                'description' => 'Obat diabetes yang merangsang pankreas menghasilkan insulin. Kerja panjang.',
                'indications' => 'Diabetes melitus tipe 2',
                'dosage' => '½ - 1 tablet sehari sebelum makan',
                'side_effects' => 'Hipoglikemia (gula darah terlalu rendah)',
                'warning' => 'BUTUH RESEP DOKTER. Waspada gejala hipoglikemia.',
                'prescription' => true,
                'image_color' => 'bg-pink-50',
                'icon' => 'fas fa-prescription'
            ],
            [
                'id' => 14,
                'name' => 'INSULIN PEN',
                'brand' => 'NovoRapid',
                'category' => 'diabetes',
                'price' => 350000,
                'discount' => 320000,
                'stock' => 20,
                'description' => 'Insulin kerja cepat dalam pena injeksi. Untuk diabetes tipe 1 dan tipe 2 berat.',
                'indications' => 'Diabetes melitus tipe 1, diabetes tipe 2 berat',
                'dosage' => 'Sesuai resep dokter',
                'side_effects' => 'Hipoglikemia, lipodistrofi di tempat suntik',
                'warning' => 'HARUS DENGAN RESEP DAN PELATIHAN DOKTER.',
                'prescription' => true,
                'image_color' => 'bg-white',
                'icon' => 'fas fa-syringe'
            ],
            
            // ALAT KESEHATAN
            [
                'id' => 15,
                'name' => 'TENSIMETER DIGITAL',
                'brand' => 'Omron',
                'category' => 'alat',
                'price' => 350000,
                'discount' => 295000,
                'stock' => 25,
                'description' => 'Alat pengukur tekanan darah digital otomatis. Mudah digunakan, akurat, dengan deteksi aritmia.',
                'indications' => 'Monitor tekanan darah harian, pasien hipertensi',
                'dosage' => '-',
                'side_effects' => '-',
                'warning' => 'Baterai tidak termasuk',
                'prescription' => false,
                'image_color' => 'bg-red-100',
                'icon' => 'fas fa-heartbeat'
            ],
            [
                'id' => 16,
                'name' => 'GLUKOMETER',
                'brand' => 'Accu-Chek',
                'category' => 'alat',
                'price' => 450000,
                'discount' => 380000,
                'stock' => 20,
                'description' => 'Alat cek gula darah dengan strip mudah didapat. Hasil dalam 5 detik, butuh sedikit darah.',
                'indications' => 'Monitor gula darah harian, pasien diabetes',
                'dosage' => '-',
                'side_effects' => '-',
                'warning' => 'Termasuk 10 strip tes dan lancet',
                'prescription' => false,
                'image_color' => 'bg-blue-100',
                'icon' => 'fas fa-tachometer-alt'
            ],
            [
                'id' => 17,
                'name' => 'OXIMETER JARI',
                'brand' => 'Beurer',
                'category' => 'alat',
                'price' => 250000,
                'discount' => 199000,
                'stock' => 30,
                'description' => 'Alat ukur saturasi oksigen (SpO2) dan denyut nadi. Penting untuk monitoring pasien dengan gangguan pernapasan.',
                'indications' => 'Monitor saturasi oksigen, pasien asma, COPD, COVID-19',
                'dosage' => '-',
                'side_effects' => '-',
                'warning' => 'Normal SpO2: 95-100%',
                'prescription' => false,
                'image_color' => 'bg-green-100',
                'icon' => 'fas fa-lungs'
            ],
            [
                'id' => 18,
                'name' => 'TERMOMETER DIGITAL',
                'brand' => 'ThermoScan',
                'category' => 'alat',
                'price' => 150000,
                'discount' => 125000,
                'stock' => 40,
                'description' => 'Termometer infrared tanpa sentuh. Hasil dalam 1 detik, aman untuk bayi dan anak.',
                'indications' => 'Ukur suhu tubuh, deteksi demam',
                'dosage' => '-',
                'side_effects' => '-',
                'warning' => 'Tidak untuk termometer telinga jika ada infeksi',
                'prescription' => false,
                'image_color' => 'bg-yellow-100',
                'icon' => 'fas fa-thermometer-half'
            ],
            
            // HERBAL
            [
                'id' => 19,
                'name' => 'JAHE MERAH KAPSUL',
                'brand' => 'HerbaNusa',
                'category' => 'herbal',
                'price' => 65000,
                'discount' => 55000,
                'stock' => 80,
                'description' => 'Ekstrak jahe merah untuk mual, mabuk perjalanan, dan meningkatkan daya tahan tubuh. Hangatkan badan.',
                'indications' => 'Mual, masuk angin, kembung, daya tahan tubuh rendah',
                'dosage' => '2 kapsul 2 kali sehari',
                'side_effects' => 'Rasa panas di lambung',
                'warning' => 'Hati-hati penderita maag aktif',
                'prescription' => false,
                'image_color' => 'bg-red-50',
                'icon' => 'fas fa-leaf'
            ],
            [
                'id' => 20,
                'name' => 'TEMU LAWAK KAPSUL',
                'brand' => 'Herbafit',
                'category' => 'herbal',
                'price' => 55000,
                'discount' => 45000,
                'stock' => 75,
                'description' => 'Herbal untuk kesehatan hati dan pencernaan. Meningkatkan nafsu makan dan fungsi hati.',
                'indications' => 'Gangguan pencernaan, nafsu makan rendah, kesehatan hati',
                'dosage' => '2 kapsul 2 kali sehari sebelum makan',
                'side_effects' => 'Sangat jarang',
                'warning' => 'Tidak untuk hepatitis akut',
                'prescription' => false,
                'image_color' => 'bg-yellow-50',
                'icon' => 'fas fa-seedling'
            ],
            [
                'id' => 21,
                'name' => 'MINYAK IKAN KOD',
                'brand' => 'Scott\'s Emulsion',
                'category' => 'herbal',
                'price' => 85000,
                'discount' => 75000,
                'stock' => 60,
                'description' => 'Sumber alami vitamin A, D, dan omega-3. Untuk pertumbuhan tulang dan daya tahan tubuh anak sampai lansia.',
                'indications' => 'Dayat tahan tubuh, kesehatan tulang, anak dalam masa pertumbuhan',
                'dosage' => '1 sendok makan 2 kali sehari',
                'side_effects' => 'Rasa amis, mual ringan',
                'warning' => 'Kocok sebelum digunakan',
                'prescription' => false,
                'image_color' => 'bg-blue-50',
                'icon' => 'fas fa-fish'
            ],
            [
                'id' => 22,
                'name' => 'PROPOLIS',
                'brand' => 'Melia Nature',
                'category' => 'herbal',
                'price' => 120000,
                'discount' => 99000,
                'stock' => 50,
                'description' => 'Ekstrak propolis sebagai antioksidan dan antibakteri alami. Meningkatkan imunitas tubuh.',
                'indications' => 'Daya tahan tubuh rendah, sariawan, radang tenggorokan',
                'dosage' => '7 tetes 3 kali sehari',
                'side_effects' => 'Alergi pada penderita alergi lebah',
                'warning' => 'Hentikan jika terjadi alergi',
                'prescription' => false,
                'image_color' => 'bg-amber-50',
                'icon' => 'fas fa-bee'
            ]
        ];
        
        // Filter products
        $filtered_products = array_filter($products, function($product) use ($search, $category) {
            $match_search = empty($search) || 
                          stripos($product['name'], $search) !== false || 
                          stripos($product['description'], $search) !== false;
            
            $match_category = $category == 'all' || $product['category'] == $category;
            
            return $match_search && $match_category;
        });
        ?>
        
        <?php if(empty($filtered_products)): ?>
        <div class="text-center py-16">
            <i class="fas fa-pills text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Obat tidak ditemukan</h3>
            <p class="text-gray-600 mb-6">Coba kata kunci lain atau pilih kategori berbeda</p>
            <a href="products.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                <i class="fas fa-redo mr-2"></i> Lihat Semua Obat
            </a>
        </div>
        <?php else: ?>
        
        <!-- Products Count -->
        <div class="mb-6 text-gray-600">
            <i class="fas fa-capsules mr-2"></i>
            Menampilkan <span class="font-bold"><?php echo count($filtered_products); ?></span> produk
            <?php if(!empty($search)): ?>
            untuk "<span class="font-bold"><?php echo htmlspecialchars($search); ?></span>"
            <?php endif; ?>
        </div>
        
        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach($filtered_products as $product): 
                $discount_percent = $product['discount'] ? round((($product['price'] - $product['discount']) / $product['price']) * 100) : 0;
            ?>
            <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden relative">
                <!-- Prescription Badge -->
                <?php if($product['prescription']): ?>
                <div class="absolute top-4 right-4 prescription-badge bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                    <i class="fas fa-prescription mr-1"></i> BUTUH RESEP
                </div>
                <?php endif; ?>
                
                <!-- Discount Badge -->
                <?php if($discount_percent > 0): ?>
                <div class="absolute top-4 left-4 bg-yellow-500 text-white px-2 py-1 rounded text-sm font-bold z-10">
                    -<?php echo $discount_percent; ?>%
                </div>
                <?php endif; ?>
                
                <!-- Stock Badge -->
                <div class="absolute top-4 <?php echo $product['prescription'] ? 'right-20' : 'right-4'; ?> bg-gray-800 text-white px-2 py-1 rounded text-xs z-10">
                    Stok: <?php echo $product['stock']; ?>
                </div>
                
                <!-- Product Image -->
                <div class="<?php echo $product['image_color']; ?> h-48 flex items-center justify-center relative">
                    <div class="text-center">
                        <i class="<?php echo $product['icon']; ?> text-6xl text-gray-600"></i>
                        <div class="mt-4 text-gray-800 font-bold"><?php echo $product['brand']; ?></div>
                    </div>
                </div>
                
                <!-- Product Info -->
                <div class="p-6">
                    <!-- Category -->
                    <div class="mb-2">
                        <span class="text-xs px-2 py-1 rounded-full 
                            <?php echo $product['category'] == 'demam' ? 'bg-red-100 text-red-800' : ''; ?>
                            <?php echo $product['category'] == 'vitamin' ? 'bg-yellow-100 text-yellow-800' : ''; ?>
                            <?php echo $product['category'] == 'jantung' ? 'bg-purple-100 text-purple-800' : ''; ?>
                            <?php echo $product['category'] == 'diabetes' ? 'bg-blue-100 text-blue-800' : ''; ?>
                            <?php echo $product['category'] == 'alat' ? 'bg-green-100 text-green-800' : ''; ?>
                            <?php echo $product['category'] == 'herbal' ? 'bg-emerald-100 text-emerald-800' : ''; ?>">
                            <?php echo strtoupper($product['category']); ?>
                        </span>
                    </div>
                    
                    <!-- Name -->
                    <h3 class="font-bold text-lg mb-2"><?php echo $product['name']; ?></h3>
                    
                    <!-- Description -->
                    <p class="text-gray-600 text-sm mb-4"><?php echo $product['description']; ?></p>
                    
                    <!-- Indications -->
                    <div class="mb-4">
                        <div class="text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-stethoscope mr-1 text-blue-600"></i> Untuk:
                        </div>
                        <p class="text-sm text-gray-600"><?php echo $product['indications']; ?></p>
                    </div>
                    
                    <!-- Dosage -->
                    <div class="mb-4">
                        <div class="text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-clock mr-1 text-green-600"></i> Dosis:
                        </div>
                        <p class="text-sm text-gray-600"><?php echo $product['dosage']; ?></p>
                    </div>
                    
                    <!-- Side Effects -->
                    <?php if(!empty($product['side_effects']) && $product['side_effects'] != '-'): ?>
                    <div class="mb-4">
                        <div class="text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-exclamation-triangle mr-1 text-yellow-600"></i> Efek Samping:
                        </div>
                        <p class="text-sm text-gray-600"><?php echo $product['side_effects']; ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Warning -->
                    <?php if(!empty($product['warning']) && $product['warning'] != '-'): ?>
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="text-sm font-medium text-red-700 mb-1">
                            <i class="fas fa-exclamation-circle mr-1"></i> Peringatan:
                        </div>
                        <p class="text-sm text-red-600"><?php echo $product['warning']; ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Price & Action -->
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <!-- Price -->
                            <div>
                                <?php if($product['discount']): ?>
                                <div class="text-lg font-bold text-gray-800">Rp <?php echo number_format($product['discount'], 0, ',', '.'); ?></div>
                                <div class="text-sm text-gray-500 line-through">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                <?php else: ?>
                                <div class="text-lg font-bold text-gray-800">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                <!-- Consult Button -->
                                <button onclick="consultProduct('<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['description']); ?>')"
                                        class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-lg text-sm font-medium">
                                    <i class="fas fa-question-circle mr-1"></i> Tanya
                                </button>
                                
                                <!-- Buy Button -->
                                <button onclick="buyProduct(
                                    <?php echo $product['id']; ?>, 
                                    '<?php echo addslashes($product['name']); ?>', 
                                    '<?php echo addslashes($product['brand']); ?>', 
                                    <?php echo $product['discount'] ?: $product['price']; ?>,
                                    <?php echo $product['prescription'] ? 'true' : 'false'; ?>
                                )"
                                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                    <i class="fas fa-shopping-cart mr-1"></i> Beli
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Prescription Notice -->
        <div class="mt-12 bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h3 class="text-xl font-bold text-blue-800 mb-4 flex items-center">
                <i class="fas fa-info-circle mr-2"></i> Informasi Penting
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-bold text-blue-700 mb-2">Obat Bebas vs Obat Keras</h4>
                    <ul class="space-y-2 text-blue-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                            <span><strong>Obat Bebas:</strong> Bisa dibeli tanpa resep dokter</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-red-500 mt-1 mr-2"></i>
                            <span><strong>Obat Keras:</strong> BUTUH RESEP DOKTER untuk keamanan</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-blue-700 mb-2">Cara Pemesanan</h4>
                    <ol class="list-decimal list-inside space-y-2 text-blue-600">
                        <li>Klik tombol "Beli" pada obat yang diinginkan</li>
                        <li>Isi data diri di form WhatsApp yang terbuka</li>
                        <li>Konfirmasi pemesanan dengan dr. Tachul</li>
                        <li>Obat dikirim via kurir ke alamat Anda</li>
                    </ol>
                </div>
            </div>
        </div>
        
        <!-- CTA Section -->
        <div class="mt-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl text-white p-8 text-center">
            <h2 class="text-3xl font-bold mb-4">Butuh Konsultasi Sebelum Membeli?</h2>
            <p class="text-xl mb-6">Konsultasikan dulu dengan dr. Tachul untuk memastikan obat yang tepat untuk kondisi Anda</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="https://wa.me/<?php echo $doctor_whatsapp; ?>?text=Halo%20dr.%20Tachul%2C%20saya%20ingin%20konsultasi%20pemilihan%20obat%20yang%20tepat" 
                   target="_blank"
                   class="bg-white text-green-600 hover:bg-gray-100 px-8 py-3 rounded-lg font-bold text-lg">
                    <i class="fab fa-whatsapp mr-2"></i> Konsultasi Gratis
                </a>
                
                <a href="consultation.php" 
                   class="bg-transparent border-2 border-white hover:bg-white/10 px-8 py-3 rounded-lg font-bold text-lg">
                    <i class="fas fa-calendar-check mr-2"></i> Buat Janji
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Apotek Online Sehat Lansia</h3>
                    <p class="text-gray-400">Menyediakan obat lengkap dengan konsultasi dokter via WhatsApp. Aman, terpercaya, dan mudah.</p>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak Dokter</h3>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <i class="fab fa-whatsapp text-green-400 mr-2"></i>
                            <span><?php echo $doctor_whatsapp; ?> (dr. Tachul)</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-400 mr-2"></i>
                            <span>Layanan 24 Jam</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-shipping-fast text-blue-400 mr-2"></i>
                            <span>Gratis Ongkir</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-400 hover:text-white">Beranda</a></li>
                        <li><a href="products.php" class="text-gray-400 hover:text-white">Semua Obat</a></li>
                        <li><a href="consultation.php" class="text-gray-400 hover:text-white">Konsultasi</a></li>
                        <li><a href="setup.php" class="text-gray-400 hover:text-white">Setup Database</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> Apotek Online Sehat Lansia. Konsultasi: <?php echo $doctor_whatsapp; ?></p>
            </div>
        </div>
    </footer>

    <!-- JavaScript Functions -->
    <script>
        // Function to buy product (opens WhatsApp with product info)
        function buyProduct(productId, productName, brand, price, needPrescription) {
            const userConfirmed = confirm(`Anda akan membeli:\n\n📦 ${productName}\n🏷️ ${brand}\n💰 Rp ${price.toLocaleString()}\n\n${needPrescription ? '⚠️ OBAT INI MEMERLUKAN RESEP DOKTER\nSilakan konsultasi dulu sebelum membeli.' : '✔️ Obat bebas, bisa langsung dibeli'}\n\nKlik "OK" untuk melanjutkan ke WhatsApp.`);
            
            if (userConfirmed) {
                let message = `Halo dr. Tachul, saya ingin membeli obat:\n\n`;
                message += `*${productName} (${brand})*\n`;
                message += `Harga: Rp ${price.toLocaleString()}\n\n`;
                
                if (needPrescription) {
                    message += `Saya sudah memiliki resep dokter untuk obat ini.\n`;
                    message += `Berikut detail resep saya:\n[ISI DETAIL RESEP DI SINI]\n\n`;
                }
                
                message += `Data diri saya:\n`;
                message += `Nama: [NAMA LENGKAP]\n`;
                message += `Alamat pengiriman: [ALAMAT LENGKAP]\n`;
                message += `No. HP: [NOMOR WHATSAPP]\n\n`;
                message += `Mohon info total biaya termasuk ongkir dan cara pembayaran.`;
                
                const whatsappUrl = `https://wa.me/<?php echo $doctor_whatsapp; ?>?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank');
            }
        }
        
        // Function to consult about product
        function consultProduct(productName, description) {
            const userMessage = prompt(`Anda ingin bertanya tentang:\n\n${productName}\n\n${description}\n\nSilakan tulis pertanyaan Anda:`, 
                                      `Apakah obat ${productName} cocok untuk kondisi saya?`);
            
            if (userMessage) {
                const message = `Halo dr. Tachul, saya ingin konsultasi tentang obat:\n\n`;
                message += `*${productName}*\n\n`;
                message += `Pertanyaan saya:\n${userMessage}\n\n`;
                message += `Kondisi saya:\n[DESKRIPSI KONDISI ANDA]\n`;
                message += `Usia: [USIA]\n`;
                message += `Riwayat penyakit: [RIWAYAT PENYAKIT]\n`;
                message += `Alergi obat: [ALERGI OBAT JIKA ADA]`;
                
                const whatsappUrl = `https://wa.me/<?php echo $doctor_whatsapp; ?>?text=${encodeURIComponent(message)}`;
                window.open(whatsappUrl, '_blank');
            }
        }
        
        // Quick order function for logged in users
        function quickOrder(productId, productName) {
            if(confirm(`Tambahkan "${productName}" ke keranjang belanja?`)) {
                // In real app, this would add to cart via AJAX
                alert(`"${productName}" telah ditambahkan ke keranjang!\n\nKlik tombol WhatsApp di pojok kanan bawah untuk menyelesaikan pemesanan.`);
            }
        }
        
        // Add to cart function
        let cart = [];
        function addToCart(productId, productName, price) {
            cart.push({
                id: productId,
                name: productName,
                price: price
            });
            
            updateCartCount();
            showNotification(`"${productName}" ditambahkan ke keranjang!`);
        }
        
        function updateCartCount() {
            const cartCount = document.getElementById('cart-count');
            if(cartCount) {
                cartCount.textContent = cart.length;
            }
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        // Initialize cart count
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
        });
    </script>
</body>
</html>