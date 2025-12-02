<?php
require_once '../../Asset/koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = $_POST['id'];
	$title = mysqli_real_escape_string($conn, $_POST['title']);
	$description = mysqli_real_escape_string($conn, $_POST['description']);

	// Jika ada gambar baru yang di-upload
	if ($_FILES['image_url']['name'] != '') {
		$image = $_FILES['image_url'];
		$imageName = time() . '-' . basename($image['name']);
		$imagePath = '../../Asset/gambar/uploads/' . $imageName;

		if (move_uploaded_file($image['tmp_name'], $imagePath)) {
			$imageUrl = 'Asset/gambar/uploads/' . $imageName;

			// Mengambil data gambar lama untuk dihapus dari server
			$query = "SELECT image_url FROM home WHERE id = '$id'";
			$result = mysqli_query($conn, $query);
			$data = mysqli_fetch_assoc($result);
			$oldImage = '../../' . $data['image_url'];

			// Hapus gambar lama jika ada
			if (file_exists($oldImage)) {
				unlink($oldImage);
			}

			// Update query
			$query = "UPDATE home SET title = '$title', description = '$description', image_url = '$imageUrl', updated_at = NOW() WHERE id = '$id'";
		} else {
			header('Location: form-ubah.php?id=' . $id . '&alert=1');
			exit;
		}
	} else {
		// Jika tidak ada gambar baru
		$query = "UPDATE home SET title = '$title', description = '$description', updated_at = NOW() WHERE id = '$id'";
	}

	// Eksekusi query
	if (mysqli_query($conn, $query)) {
		header('Location: index.php?alert=3');
		exit;
	} else {
		header('Location: form-ubah.php?id=' . $id . '&alert=1');
		exit;
	}
} else {
	header('Location: form-ubah.php?alert=1');
	exit;
}
