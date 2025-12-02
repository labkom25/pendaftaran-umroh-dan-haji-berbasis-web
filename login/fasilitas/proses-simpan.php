<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_POST['submit'])) {
	$nama_fasilitas = mysqli_real_escape_string($conn, $_POST['nama_fasilitas']);
	$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

	$sql = "INSERT INTO fasilitas (nama_fasilitas, deskripsi) VALUES ('$nama_fasilitas', '$deskripsi')";
	if (mysqli_query($conn, $sql)) {
		echo "<script>
                alert('Data fasilitas berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
	} else {
		echo "<script>
                alert('Gagal menambahkan data fasilitas: " . mysqli_error($conn) . "');
                window.location.href = 'form-tambah.php';
              </script>";
	}
} else {
	header('Location: form-tambah.php');
	exit();
}
