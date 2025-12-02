<?php
require_once '../../Asset/koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);

  // Upload file logo
  $target_dir = "../../Asset/gambar/uploads/";
  $logo = basename($_FILES['logo']['name']);
  $target_file = $target_dir . $logo;
  $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

  // Validasi file
  if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
    die("Format file tidak diizinkan. Hanya jpg, jpeg, dan png yang diperbolehkan.");
  }

  // Pindahkan file
  if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
    // Simpan data ke database
    $query = "INSERT INTO contact (logo, nama) VALUES ('$logo', '$nama')";
    if (mysqli_query($conn, $query)) {
      header("Location: index.php?alert=2");
    } else {
      die("Gagal menyimpan data: " . mysqli_error($conn));
    }
  } else {
    die("Gagal mengupload file.");
  }
} else {
  header("Location: form-tambah.php");
}
?>
