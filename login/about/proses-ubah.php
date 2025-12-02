<?php
require_once '../../Asset/koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $nomor_izin_pihk = mysqli_real_escape_string($conn, $_POST['nomor_izin_pihk']);
    $link_peta = mysqli_real_escape_string($conn, $_POST['link_peta']);

    $query = "UPDATE about 
              SET nama_perusahaan = '$nama_perusahaan', 
                  deskripsi = '$deskripsi', 
                  nomor_izin_pihk = '$nomor_izin_pihk', 
                  link_peta = '$link_peta' 
              WHERE id = '$id'";
              
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?alert=3"); // Berhasil diubah
    } else {
        die("Gagal mengubah data: " . mysqli_error($conn));
    }
} else {
    header("Location: index.php");
}
?>
