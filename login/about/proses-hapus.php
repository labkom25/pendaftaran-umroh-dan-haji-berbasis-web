<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM about WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?alert=4"); // Berhasil dihapus
    } else {
        die("Gagal menghapus data: " . mysqli_error($conn));
    }
} else {
    header("Location: index.php");
}
?>
