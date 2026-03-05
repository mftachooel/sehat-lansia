<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_sehat_lansia');

// WhatsApp Doctor Number
define('DOCTOR_WHATSAPP', '081216717725');
define('DOCTOR_NAME', 'dr. Tachul');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (mysqli_query($conn, $sql)) {
    mysqli_select_db($conn, DB_NAME);
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// ===================== FUNCTIONS =====================

// Function to sanitize input
function sanitize($input) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($input))));
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Redirect if already logged in
function requireLogout() {
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit();
    }
}

// Get user data by ID
function getUserData($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Function to check user role
function checkRole($required_role) {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != $required_role) {
        header('Location: dashboard.php');
        exit();
    }
}

// Function to get role badge color
function getRoleColor($role) {
    switch($role) {
        case 'admin': return 'bg-purple-100 text-purple-800';
        case 'dokter': return 'bg-green-100 text-green-800';
        case 'pasien': return 'bg-blue-100 text-blue-800';
        default: return 'bg-gray-100 text-gray-800';
    }
}

// Function to get role display name
function getRoleDisplayName($role) {
    switch($role) {
        case 'admin': return 'Administrator';
        case 'dokter': return 'Dokter';
        case 'pasien': return 'Pasien';
        default: return 'User';
    }
}

// Function to get role icon
function getRoleIcon($role) {
    switch($role) {
        case 'admin': return 'fas fa-user-cog';
        case 'dokter': return 'fas fa-user-md';
        case 'pasien': return 'fas fa-user';
        default: return 'fas fa-user';
    }
}

// Function to log error
function logError($error) {
    $log_file = 'error_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $message = "[$timestamp] ERROR: $error\n";
    file_put_contents($log_file, $message, FILE_APPEND);
}

// Function to show success message
function showSuccess($message) {
    return '<div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-green-700">' . $message . '</p>
                    </div>
                </div>
            </div>';
}

// Function to show error message
function showError($message) {
    return '<div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-red-700">' . $message . '</p>
                    </div>
                </div>
            </div>';
}

// Function to format date
function formatDate($date, $format = 'd F Y') {
    return date($format, strtotime($date));
}

// Function to calculate age from birth date
function calculateAge($birth_date) {
    $birth = new DateTime($birth_date);
    $today = new DateTime();
    $age = $today->diff($birth);
    return $age->y;
}

// Function to generate random string
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to validate phone number (Indonesian format)
function validatePhone($phone) {
    return preg_match('/^08[1-9][0-9]{7,10}$/', $phone);
}

// Function to redirect with message
function redirectWithMessage($url, $type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
    header("Location: $url");
    exit();
}

// Function to show flash message
function showFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        
        if ($message['type'] == 'success') {
            return showSuccess($message['message']);
        } else {
            return showError($message['message']);
        }
    }
    return '';
}

// Function to check if user has permission
function hasPermission($permission) {
    if (!isLoggedIn()) return false;
    
    $user_role = $_SESSION['user_role'];
    $permissions = [
        'admin' => ['manage_users', 'manage_products', 'view_reports', 'all'],
        'dokter' => ['view_patients', 'create_prescriptions', 'view_appointments'],
        'pasien' => ['view_profile', 'create_appointments', 'view_health_records']
    ];
    
    return in_array($permission, $permissions[$user_role] ?? []) || 
           in_array('all', $permissions[$user_role] ?? []);
}

// Function to get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Function to get current user role
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

// Function to get current user name
function getCurrentUserName() {
    return $_SESSION['user_name'] ?? 'Guest';
}

// Function to check if user is admin
function isAdmin() {
    return getCurrentUserRole() == 'admin';
}

// Function to check if user is doctor
function isDoctor() {
    return getCurrentUserRole() == 'dokter';
}

// Function to check if user is patient
function isPatient() {
    return getCurrentUserRole() == 'pasien';
}

// Function to generate WhatsApp consultation URL
function getWhatsAppUrl($message = '') {
    if (empty($message)) {
        $message = "Halo " . DOCTOR_NAME . ", saya ingin konsultasi kesehatan";
    }
    return "https://wa.me/" . DOCTOR_WHATSAPP . "?text=" . urlencode($message);
}

// Function to get doctor's WhatsApp number
function getDoctorWhatsApp() {
    return DOCTOR_WHATSAPP;
}

// Function to get doctor's name
function getDoctorName() {
    return DOCTOR_NAME;
}

// Auto-create tables if not exists
function createTablesIfNotExists() {
    global $conn;
    
    // Table: users
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        birth_date DATE NOT NULL,
        age INT,
        phone VARCHAR(20),
        address TEXT,
        blood_type VARCHAR(5),
        allergies TEXT,
        emergency_contact VARCHAR(20),
        role ENUM('pasien', 'dokter', 'admin') DEFAULT 'pasien',
        profile_image VARCHAR(255),
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($conn, $sql);
    
    // Table: health_records
    $sql = "CREATE TABLE IF NOT EXISTS health_records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        blood_pressure VARCHAR(20),
        blood_sugar DECIMAL(5,2),
        heart_rate INT,
        weight DECIMAL(5,2),
        temperature DECIMAL(4,1),
        notes TEXT,
        record_date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($conn, $sql);
    
    // Table: appointments
    $sql = "CREATE TABLE IF NOT EXISTS appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        doctor_name VARCHAR(100),
        doctor_phone VARCHAR(20),
        appointment_date DATE,
        appointment_time TIME,
        status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
        reason TEXT,
        symptoms TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($conn, $sql);
    
    // Table: medications
    $sql = "CREATE TABLE IF NOT EXISTS medications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        medicine_name VARCHAR(100),
        dosage VARCHAR(50),
        frequency VARCHAR(50),
        start_date DATE,
        end_date DATE,
        instructions TEXT,
        prescribed_by VARCHAR(100),
        status ENUM('active', 'completed', 'stopped') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($conn, $sql);
    
    // Table: products
    $sql = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        category ENUM('demam', 'vitamin', 'jantung', 'diabetes', 'alat', 'herbal') DEFAULT 'vitamin',
        price DECIMAL(10,2) NOT NULL,
        discount_price DECIMAL(10,2),
        stock INT DEFAULT 0,
        image VARCHAR(255),
        dosage VARCHAR(100),
        side_effects TEXT,
        indications TEXT,
        contraindications TEXT,
        is_prescription BOOLEAN DEFAULT FALSE,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    mysqli_query($conn, $sql);
}

// Call function to create tables
createTablesIfNotExists();

// Add demo data if tables are empty
function addDemoData() {
    global $conn;
    
    // Check if users table is empty
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
    $row = mysqli_fetch_assoc($result);
    
    if ($row['count'] == 0) {
        // Add demo users
        $hashed_password = password_hash('password123', PASSWORD_DEFAULT);
        
        $users = [
            "('Budi Santoso', 'budi@example.com', '$hashed_password', '1955-06-15', 68, '081234567890', 'Jl. Melati No. 123, Jakarta', 'O+', 'Tidak ada', '081388899900', 'pasien', NULL, TRUE)",
            "('Siti Rahayu', 'siti@example.com', '$hashed_password', '1960-03-25', 63, '081987654321', 'Jl. Anggrek No. 45, Bandung', 'A+', 'Penicillin', '081577788899', 'pasien', NULL, TRUE)",
            "('dr. Tachul', 'dokter@example.com', '$hashed_password', '1975-08-12', 48, '081216717725', 'Rumah Sakit Umum Jakarta', 'B+', NULL, '081600011122', 'dokter', NULL, TRUE)",
            "('Admin System', 'admin@example.com', '$hashed_password', '1990-01-01', 33, '081500000000', 'Admin Office', 'O-', NULL, '081699988877', 'admin', NULL, TRUE)"
        ];
        
        foreach ($users as $user) {
            mysqli_query($conn, "INSERT IGNORE INTO users (name, email, password, birth_date, age, phone, address, blood_type, allergies, emergency_contact, role, profile_image, is_active) VALUES $user");
        }
    }
}

// Uncomment line below to auto-add demo data (use only in development)
// addDemoData();

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>