<?php
// Konfigurasi database
$host = "localhost";       // Nama host, biasanya localhost
$username = "root";        // Username database, default root
$password = "";            // Password database, kosong jika default
$database = "travel";   // Nama database yang digunakan

// Membuat koneksi ke database
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
