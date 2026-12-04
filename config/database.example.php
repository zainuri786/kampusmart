<?php
/**
 * Konfigurasi koneksi database MySQL menggunakan PDO (PHP Data Objects).
 * File ini dipanggil oleh halaman lain yang membutuhkan akses database.
 */

$host     = 'localhost';
$dbname   = 'db_kampusmart';
$username = 'root';
$password = ''; // Default Laragon dan XAMPP di Windows kosong
$charset  = 'utf8mb4';

// DSN (Data Source Name): alamat identitas server dan nama database tujuan
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// Opsi keamanan dan perilaku PDO
$options = [
    // Menampilkan error SQL sebagai Exception agar mudah dilacak saat debugging
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Mengembalikan hasil query sebagai array asosiatif (contoh: $user['nama'])
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Mematikan emulasi agar prepared statement diproses langsung oleh MySQL (anti SQL Injection)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Membuat objek koneksi PDO yang akan dipakai di seluruh file aplikasi
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Hentikan eksekusi jika koneksi gagal dan tampilkan pesan error
    die("Koneksi ke database KampusMart gagal: " . $e->getMessage());
}