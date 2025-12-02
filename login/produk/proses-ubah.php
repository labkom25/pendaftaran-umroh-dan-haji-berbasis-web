<?php
require_once '../../Asset/koneksi/koneksi.php';

// Mengecek apakah form disubmit
if (isset($_POST['submit'])) {
    // Menyimpan data yang diinputkan dari form
    $id = $_POST['id'];
    $nama_produk = $_POST['nama_produk'];
    $jenis_produk = $_POST['jenis_produk'];
    $klasifikasi_produk = $_POST['klasifikasi_produk'];
    $jenis_kamar = $_POST['jenis_kamar'];

    // Proses upload file gambar
    $image = $_FILES['image'];
    $image_name = $image['name'];
    $image_tmp = $image['tmp_name'];
    $image_error = $image['error'];

    // Tentukan direktori untuk menyimpan gambar
    $upload_dir = '../../uploads/';
    $image_path = $upload_dir . basename($image_name);

    // Query untuk update data produk
    if ($image_error === 0) {
        // Jika ada gambar baru yang di-upload, simpan gambar tersebut
        if (move_uploaded_file($image_tmp, $image_path)) {
            $sql = "UPDATE produk SET nama_produk = ?, jenis_produk = ?, klasifikasi_produk = ?, jenis_kamar = ?, image_url = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $nama_produk, $jenis_produk, $klasifikasi_produk, $jenis_kamar, $image_path, $id);
            
            if ($stmt->execute()) {
                echo "<script>alert('Data produk berhasil diubah'); window.location.href = 'index.php';</script>";
            } else {
                echo "<script>alert('Terjadi kesalahan saat mengubah data'); window.location.href = 'form-ubah.php?id=$id';</script>";
            }
        } else {
            echo "<script>alert('Terjadi kesalahan saat mengupload gambar'); window.location.href = 'form-ubah.php?id=$id';</script>";
        }
    } else {
        // Jika tidak ada gambar yang di-upload, update data produk tanpa mengganti gambar
        $sql = "UPDATE produk SET nama_produk = ?, jenis_produk = ?, klasifikasi_produk = ?, jenis_kamar = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nama_produk, $jenis_produk, $klasifikasi_produk, $jenis_kamar, $id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data produk berhasil diubah'); window.location.href = 'index.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat mengubah data'); window.location.href = 'form-ubah.php?id=$id';</script>";
        }
    }
}
?>
