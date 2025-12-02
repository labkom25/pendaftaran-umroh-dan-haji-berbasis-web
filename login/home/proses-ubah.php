<?php
require_once '../../Asset/koneksi/koneksi.php';

// Periksa apakah form telah dikirimkan
if (isset($_POST['submit'])) {
	// Ambil data dari form
	$id = intval($_POST['id']); // Pastikan ID adalah integer
	$nama_fasilitas = trim(mysqli_real_escape_string($conn, $_POST['nama_fasilitas']));
	$deskripsi = trim(mysqli_real_escape_string($conn, $_POST['deskripsi']));

	// Validasi input
	if (empty($id) || empty($nama_fasilitas) || empty($deskripsi)) {
		echo "<script>
                alert('Semua field harus diisi!');
                window.history.back(); // Kembali ke halaman sebelumnya
              </script>";
		exit();
	}

	// Query untuk update data fasilitas
	$query = "UPDATE fasilitas 
              SET nama_fasilitas = '$nama_fasilitas', deskripsi = '$deskripsi' 
              WHERE id = $id";

	// Eksekusi query
	if (mysqli_query($conn, $query)) {
		echo "<script>
                alert('Data fasilitas berhasil diperbarui!');
                window.location.href = 'index.php'; // Kembali ke halaman utama
              </script>";
	} else {
		echo "<script>
                alert('Gagal memperbarui data fasilitas: " . mysqli_error($conn) . "');
                window.history.back(); // Kembali ke halaman sebelumnya
              </script>";
	}
} else {
	// Redirect jika file ini diakses langsung tanpa data POST
	header('Location: index.php');
	exit();
}
