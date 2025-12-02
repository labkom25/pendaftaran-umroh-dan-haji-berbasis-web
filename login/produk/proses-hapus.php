<?php
require_once '../../Asset/koneksi/koneksi.php';

// Pastikan ID diterima melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk menghapus produk berdasarkan ID
    $sql = "DELETE FROM produk WHERE id = ?";

    // Persiapkan statement untuk mencegah SQL Injection
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    // Eksekusi query
    if ($stmt->execute()) {
        // Jika sukses, redirect ke halaman daftar produk dengan pesan sukses
        echo "<script>alert('Data produk berhasil dihapus'); window.location.href = 'index.php';</script>";
    } else {
        // Jika gagal, tampilkan pesan error
        echo "<script>alert('Terjadi kesalahan saat menghapus data'); window.location.href = 'index.php';</script>";
    }
} else {
    // Jika ID tidak diterima, arahkan ke halaman index
    echo "<script>alert('ID tidak valid'); window.location.href = 'index.php';</script>";
    exit;
}
?>
