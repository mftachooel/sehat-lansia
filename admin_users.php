<?php
require_once 'config.php';
requireLogin();

// Only admin can access
if ($_SESSION['user_role'] != 'admin') {
    header('Location: dashboard.php');
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'db_sehat_lansia');

// Handle user actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $user_id = intval($_GET['id']);
    
    switch($action) {
        case 'activate':
            mysqli_query($conn, "UPDATE users SET is_active = TRUE WHERE id = $user_id");
            break;
        case 'deactivate':
            mysqli_query($conn, "UPDATE users SET is_active = FALSE WHERE id = $user_id");
            break;
        case 'delete':
            mysqli_query($conn, "DELETE FROM users WHERE id = $user_id AND role != 'admin'");
            break;
    }
}

// Get all users
$query = "SELECT * FROM users ORDER BY role, name";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="dashboard.php" class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-user-cog text-purple-600 mr-2"></i>
                        Admin<span class="text-purple-600">Panel</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="profile.php" class="text-gray-700 hover:text-purple-600">Profil</a>
                    <a href="dashboard.php" class="text-gray-700 hover:text-purple-600">Dashboard</a>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-2 text-purple-800">
            <i class="fas fa-users-cog mr-2"></i> Kelola Pengguna
        </h1>
        <p class="text-gray-600 mb-8">Kelola semua akun pengguna sistem Sehat Lansia</p>
        
        <!-- User Statistics -->
        <?php
        $total_users = mysqli_num_rows($result);
        mysqli_data_seek($result, 0);
        
        $query_stats = "SELECT 
            COUNT(*) as total,
            SUM(role = 'pasien') as patients,
            SUM(role = 'dokter') as doctors,
            SUM(role = 'admin') as admins,
            SUM(is_active = TRUE) as active
            FROM users";
        $stats = mysqli_fetch_assoc(mysqli_query($conn, $query_stats));
        ?>
        
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-purple-600"><?php echo $stats['total']; ?></div>
                <div class="text-gray-600 text-sm">Total User</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-blue-600"><?php echo $stats['patients']; ?></div>
                <div class="text-gray-600 text-sm">Pasien</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-green-600"><?php echo $stats['doctors']; ?></div>
                <div class="text-gray-600 text-sm">Dokter</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-purple-600"><?php echo $stats['admins']; ?></div>
                <div class="text-gray-600 text-sm">Admin</div>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="text-2xl font-bold text-green-600"><?php echo $stats['active']; ?></div>
                <div class="text-gray-600 text-sm">Aktif</div>
            </div>
        </div>
        
        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold">Daftar Semua Pengguna</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">ID</th>
                            <th class="p-4 text-left">Nama</th>
                            <th class="p-4 text-left">Email</th>
                            <th class="p-4 text-left">Role</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-left">Bergabung</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($result)): 
                            $role_color = $user['role'] == 'admin' ? 'bg-purple-100 text-purple-800' : 
                                         ($user['role'] == 'dokter' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800');
                        ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4"><?php echo $user['id']; ?></td>
                            <td class="p-4 font-medium"><?php echo $user['name']; ?></td>
                            <td class="p-4"><?php echo $user['email']; ?></td>
                            <td class="p-4">
                                <span class="px-3 py-1 rounded-full text-sm <?php echo $role_color; ?>">
                                    <?php echo $user['role']; ?>
                                </span>
                            </td>
                            <td class="p-4">
                                <?php if($user['is_active']): ?>
                                <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">
                                    Aktif
                                </span>
                                <?php else: ?>
                                <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-800">
                                    Nonaktif
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-sm text-gray-600">
                                <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td class="p-4">
                                <div class="flex space-x-2">
                                    <?php if($user['id'] != $_SESSION['user_id']): ?>
                                        <?php if($user['is_active']): ?>
                                        <a href="?action=deactivate&id=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('Nonaktifkan user <?php echo $user['name']; ?>?')"
                                           class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-3 py-1 rounded text-sm">
                                            Nonaktifkan
                                        </a>
                                        <?php else: ?>
                                        <a href="?action=activate&id=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('Aktifkan user <?php echo $user['name']; ?>?')"
                                           class="bg-green-100 hover:bg-green-200 text-green-700 px-3 py-1 rounded text-sm">
                                            Aktifkan
                                        </a>
                                        <?php endif; ?>
                                        
                                        <?php if($user['role'] != 'admin'): ?>
                                        <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('Hapus permanen user <?php echo $user['name']; ?>?')"
                                           class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded text-sm">
                                            Hapus
                                        </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-sm">Akun Anda</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Demo Users Info -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h3 class="text-lg font-bold text-blue-800 mb-4">
                <i class="fas fa-info-circle mr-2"></i> Akun Demo yang Tersedia
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-4 rounded-lg">
                    <h4 class="font-bold text-blue-700">👨‍🦳 Pasien 1</h4>
                    <p><strong>Email:</strong> budi@example.com</p>
                    <p><strong>Password:</strong> password123</p>
                    <p class="text-sm text-gray-600 mt-2">Bisa: catat kesehatan, buat janji, beli obat</p>
                </div>
                <div class="bg-white p-4 rounded-lg">
                    <h4 class="font-bold text-green-700">👨‍⚕️ Dokter</h4>
                    <p><strong>Email:</strong> dokter@example.com</p>
                    <p><strong>Password:</strong> password123</p>
                    <p class="text-sm text-gray-600 mt-2">Bisa: lihat pasien, buat resep, konsultasi</p>
                </div>
                <div class="bg-white p-4 rounded-lg">
                    <h4 class="font-bold text-purple-700">👨‍💼 Admin</h4>
                    <p><strong>Email:</strong> admin@example.com</p>
                    <p><strong>Password:</strong> password123</p>
                    <p class="text-sm text-gray-600 mt-2">Bisa: kelola semua user dan sistem</p>
                </div>
            </div>
        </div>
        
        <!-- Back to Profile -->
        <div class="mt-8 text-center">
            <a href="profile.php" class="inline-flex items-center text-purple-600 hover:text-purple-800">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Profil Admin
            </a>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>