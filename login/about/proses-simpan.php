<?php
require_once '../../Asset/koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_perusahaan = mysqli_real_escape_string($conn, $_POST['nama_perusahaan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $nomor_izin_pihk = mysqli_real_escape_string($conn, $_POST['nomor_izin_pihk']);
    $link_peta = mysqli_real_escape_string($conn, $_POST['link_peta']);

    $query = "INSERT INTO about (nama_perusahaan, deskripsi, nomor_izin_pihk, link_peta) 
              VALUES ('$nama_perusahaan', '$deskripsi', '$nomor_izin_pihk', '$link_peta')";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?alert=2");
    } else {
        die("Gagal menyimpan data: " . mysqli_error($conn));
    }
} else {
    header("Location: form-tambah.php");
}
?>
