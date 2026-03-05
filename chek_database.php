<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_kesehatan_lansia';

$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("❌ Koneksi MySQL gagal: " . mysqli_connect_error());
}
echo "✅ Koneksi MySQL berhasil<br>";

// Cek database
if (mysqli_select_db($conn, $database)) {
    echo "✅ Database '$database' ditemukan<br>";
} else {
    echo "❌ Database '$database' tidak ditemukan, mencoba membuat...<br>";
    $sql = "CREATE DATABASE $database CHARACTER SET utf8 COLLATE utf8_general_ci";
    if (mysqli_query($conn, $sql)) {
        echo "✅ Database '$database' berhasil dibuat<br>";
        mysqli_select_db($conn, $database);
    } else {
        echo "❌ Gagal membuat database: " . mysqli_error($conn) . "<br>";
        exit();
    }
}

// Cek tabel users
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if ($result && mysqli_num_rows($result) > 0) {
    echo "✅ Tabel 'users' ditemukan<br>";
    
    // Cek struktur tabel
    $columns = mysqli_query($conn, "DESCRIBE users");
    echo "<h3>Struktur Tabel Users:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    while($row = mysqli_fetch_assoc($columns)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tabel 'users' tidak ditemukan<br>";
}

// Cek data existing
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "<br>📊 Total users: " . $row['total'] . "<br>";
}

mysqli_close($conn);
?>