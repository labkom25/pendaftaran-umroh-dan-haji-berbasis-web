<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        $targetDir = '../../Asset/gambar/uploads/'; // Updated directory for uploads
        $targetFile = $targetDir . basename($imageName);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Check if file is an actual image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check === false) {
            die("File yang diunggah bukan gambar.");
        }

        // Allow certain file formats
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
            die("Hanya file JPG, JPEG, dan PNG yang diizinkan.");
        }

        // Move uploaded file to target directory
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            die("Gagal mengunggah file.");
        }
    } else {
        die("File gambar tidak diunggah.");
    }

    // Insert data into the database
    $imageUrl = 'Asset/gambar/uploads/' . $imageName; // Path relative to the project root
    $sql = "INSERT INTO produk (title, description, image_url) VALUES ('$title', '$description', '$imageUrl')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?message=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: form-tambah.php");
}
