<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Ambil data logo untuk menghapus file
  $query = "SELECT logo FROM contact WHERE id = $id";
  $result = mysqli_query($conn, $query);
  $data = mysqli_fetch_assoc($result);

  if ($data) {
    $logo_path = "../../Asset/gambar/uploads/" . $data['logo'];

    // Hapus data dari database
    $delete_query = "DELETE FROM contact WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
      // Hapus file logo jika ada
      if (file_exists($logo_path)) {
        unlink($logo_path);
      }
      header("Location: index.php?alert=4");
    } else {
      die("Gagal menghapus data: " . mysqli_error($conn));
    }
  } else {
    die("Data tidak ditemukan.");
  }
} else {
  header("Location: index.php");
}
?>
