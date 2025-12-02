<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_GET['id'])) {
	$id = intval($_GET['id']); // Mengamankan ID dari input

	// Query hapus data
	$sql = "DELETE FROM fasilitas WHERE id = $id";
	if (mysqli_query($conn, $sql)) {
		echo "<script>
                alert('Data fasilitas berhasil dihapus!');
                window.location.href = 'index.php';
              </script>";
	} else {
		echo "<script>
                alert('Gagal menghapus data fasilitas: " . mysqli_error($conn) . "');
                window.location.href = 'index.php';
              </script>";
	}
} else {
	header('Location: index.php');
	exit();
}
