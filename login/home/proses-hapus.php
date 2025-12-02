<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_GET['id'])) {
	$id = $_GET['id'];

	// Ambil data gambar yang ada di database sebelum menghapus
	$query = "SELECT image_url FROM home WHERE id = '$id'";
	$result = mysqli_query($conn, $query);
	$data = mysqli_fetch_assoc($result);

	if ($data) {
		$imagePath = '../../' . $data['image_url'];

		// Hapus file gambar dari server jika ada
		if (file_exists($imagePath)) {
			unlink($imagePath);
		}

		// Hapus data dari database
		$query = "DELETE FROM home WHERE id = '$id'";

		if (mysqli_query($conn, $query)) {
			header('Location: index.php?alert=4'); // Redirect ke index.php setelah berhasil
			exit;
		} else {
			header('Location: index.php?alert=1'); // Redirect ke index.php jika ada kesalahan
			exit;
		}
	} else {
		header('Location: index.php?alert=1'); // Redirect jika data tidak ditemukan
		exit;
	}
} else {
	header('Location: index.php?alert=1'); // Redirect jika id tidak ada
	exit;
}
