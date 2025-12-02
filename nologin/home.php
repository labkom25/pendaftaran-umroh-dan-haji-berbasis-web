<?php
include '../Asset/koneksi/koneksi.php';

// Query untuk mengambil data dari tabel 'home'
$query = "SELECT * FROM home LIMIT 1";
$result = $conn->query($query);

// Periksa apakah query berhasil dan ada data yang ditemukan
if ($result && $result->num_rows > 0) {
    $home = $result->fetch_assoc();
} else {
    // Jika tidak ada data, set nilai default atau tampilkan pesan error
    $home = [
        'title' => 'Default Title',
        'content' => 'Content not available.',
        'image' => ''
    ];
}

$conn->close(); // Menutup koneksi database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>

<body>
    <div class="container mt-5">
        <h1><?= htmlspecialchars($home['title']) ?></h1>
        <p><?= htmlspecialchars($home['content']) ?></p>
        <?php if (!empty($home['image'])): ?>
            <img src="<?= htmlspecialchars($home['image']) ?>" alt="Home Image" class="img-fluid">
        <?php endif; ?>
    </div>
</body>

</html>