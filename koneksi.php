<?php
declare(strict_types=1);

// Sesuaikan jika konfigurasi MySQL XAMPP kamu berbeda.
$host = '127.0.0.1';
$database = 'db_ppdb';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL XAMPP aktif dan database db_ppdb sudah dibuat.');
}
