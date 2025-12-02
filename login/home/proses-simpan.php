<?php
require_once '../../Asset/koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = mysqli_real_escape_string($conn, $_POST['title']);
	$description = mysqli_real_escape_string($conn, $_POST['description']);

	$image = $_FILES['image_url'];
	$imageName = time() . '-' . basename($image['name']);
	$imagePath = '../../Asset/gambar/uploads/' . $imageName;

	if (move_uploaded_file($image['tmp_name'], $imagePath)) {
		$query = "INSERT INTO home (title, description, image_url, created_at) VALUES ('$title', '$description', 'Asset/gambar/uploads/$imageName', NOW())";

		if (mysqli_query($conn, $query)) {
			header('Location: index.php?alert=2');
			exit;
		} else {
			header('Location: form-tambah.php?alert=1');
			exit;
		}
	} else {
		header('Location: form-tambah.php?alert=1');
		exit;
	}
} else {
	header('Location: form-tambah.php?alert=1');
	exit;
}
