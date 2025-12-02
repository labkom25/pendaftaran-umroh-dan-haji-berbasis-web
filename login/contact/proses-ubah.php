<?php
require_once '../../Asset/koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = intval($_POST['id']);
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);

  // Ambil data lama untuk logo
  $query = mysqli_query($conn, "SELECT logo FROM contact WHERE id = $id");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    die("Data tidak ditemukan.");
  }

  $logo_lama = $data['logo'];
  $logo = $logo_lama;

  // Cek apakah file baru diunggah
  if (!empty($_FILES['logo']['name'])) {
    $target_dir = "../../Asset/gambar/uploads/";
    $logo_baru = basename($_FILES['logo']['name']);
    $target_file = $target_dir . $logo_baru;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi file
    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
      die("Format file tidak diizinkan. Hanya jpg, jpeg, dan png yang diperbolehkan.");
    }

    // Pindahkan file baru
    if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
      // Hapus file lama jika ada
      if (file_exists($target_dir . $logo_lama)) {
        unlink($target_dir . $logo_lama);
      }
      $logo = $logo_baru;
    } else {
      die("Gagal mengupload file.");
    }
  }

  // Update data di database
  $query = "UPDATE contact SET nama = '$nama', logo = '$logo' WHERE id = $id";
  if (mysqli_query($conn, $query)) {
    header("Location: index.php?alert=3");
  } else {
    die("Gagal mengubah data: " . mysqli_error($conn));
  }
} else {
  header("Location: index.php");
}
?>
