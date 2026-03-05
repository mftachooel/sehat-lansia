<?php
// debug_register.php
echo "<h1>Debug Register Process</h1>";

// Test koneksi database
$conn = mysqli_connect('localhost', 'root', '', 'db_kesehatan_lansia');

if (!$conn) {
    echo "❌ Database connection failed: " . mysqli_connect_error();
} else {
    echo "✅ Database connected<br>";
    
    // Test query
    $result = mysqli_query($conn, "SELECT * FROM users LIMIT 1");
    if ($result) {
        echo "✅ Query successful<br>";
        echo "Total users: " . mysqli_num_rows($result) . "<br>";
    } else {
        echo "❌ Query failed: " . mysqli_error($conn) . "<br>";
    }
    
    // Test password hash
    $password = 'password123';
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    echo "Password test: $password -> " . substr($hashed, 0, 20) . "...<br>";
    
    // Test password verify
    $verify = password_verify($password, $hashed);
    echo "Password verify: " . ($verify ? "✅ Success" : "❌ Failed") . "<br>";
}

// Test form data simulation
echo "<h2>Form Simulation</h2>";
$_POST = [
    'name' => 'admin account',
    'email' => 'admin@gmail.com',
    'password' => 'tachul09',
    'confirm_password' => 'tachul09',
    'birth_date' => '1990-01-01',
    'phone' => '081234567890'
];

echo "<pre>";
print_r($_POST);
echo "</pre>";
?>