<?php
// Setup admin user
require_once __DIR__ . '/../bootstrap/app.php';

// Get database connection
$db = \Illuminate\Support\Facades\DB::connection();

// Hash password: admin123
$password = '$2y$12$QyfGPDLgCk5mQB4MShd.Fe7N.4kXHDPJJkwvHPjLF8pLEMKFp8eFe';

// Insert admin user
$db->table('users')->insertOrIgnore([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => $password,
    'role' => 'admin',
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "<h2>✓ Admin User Berhasil Dibuat!</h2>";
echo "<p><strong>Email:</strong> admin@test.com</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><a href='/admin/login'>Ke Halaman Login</a></p>";
