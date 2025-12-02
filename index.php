<!DOCTYPE html>
<?php
// Masukkan file koneksi ke database
include 'Asset/koneksi/koneksi.php';

// Ambil semua data dari tabel home
$sql = "SELECT * FROM home ORDER BY created_at DESC";
$result = $conn->query($sql);

// Data default jika tabel kosong
$defaultData = [
    'title' => 'Welcome to AL-Bahjah Travel',
    'description' => 'Start your adventure today. Explore our amazing products and services!',
    'image_url' => 'Asset/gambar/default.jpg'
];

// Simpan data hasil query
$homeDataList = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $homeDataList[] = $row;
    }
} else {
    $homeDataList[] = $defaultData;
}

// Ambil semua data dari tabel produk
$sqlProduk = "SELECT * FROM produk ORDER BY created_at DESC"; 
$resultProduk = $conn->query($sqlProduk);
$produkDataList = [];
if ($resultProduk && $resultProduk->num_rows > 0) {
    while ($row = $resultProduk->fetch_assoc()) {
        $produkDataList[] = $row;
    }
}

// Ambil semua data dari tabel fasilitas
$sqlFasilitas = "SELECT * FROM fasilitas ORDER BY created_at DESC";
$resultFasilitas = $conn->query($sqlFasilitas);

$fasilitasDataList = [];
if ($resultFasilitas && $resultFasilitas->num_rows > 0) {
    while ($row = $resultFasilitas->fetch_assoc()) {
        $fasilitasDataList[] = $row;
    }
}

?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <style>
        .header-section {
            padding: 60px 0 30px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
            margin-bottom: 50px;
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .header-section p {
            font-size: 1.2rem;
            margin: 0;
        }

        body {
            background-image: url('Asset/gambar/bg1.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: rgba(62, 123, 39, 0.7);
            box-shadow: none;
            padding: 15px 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white !important;
            font-weight: bold;
            font-size: 1.5rem;
            margin-right: 20px;
        }

        .navbar .navbar-brand img {
            height: 35px;
            width: auto;
        }

        .navbar .nav-link {
            color: white !important;
            padding-left: 15px;
            font-size: 1.1rem;
        }

        .navbar .nav-link:hover {
            color: #d4e9cf !important;
        }

        .navbar .btn-login {
            background: none;
            color: white;
            padding: 5px 15px;
            border: none;
            margin-left: auto;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .navbar .btn-login:hover {
            background-color: white;
            color: #3E7B27;
        }


        .header-section {
            padding: 80px 0 30px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
            margin-bottom: 50px;
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .header-section p {
            font-size: 1.2rem;
            margin: 0;
        }

        .content {
            margin-top: 80px;
            padding: 30px 0;

        }


        .content-item {
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            gap: 30px;
            padding-left: 4cm;
            margin-bottom: 4cm;
        }

        .content-item img {
            max-width: 500px;
            height: auto;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.7);
        }

        .content-item .text-content {
            max-width: 600px;
            text-align: left;
        }

        .content-item .text-content h1 {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
            margin-bottom: 20px;
        }

        .content-item .text-content p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.7);
            line-height: 1.6;
        }

        #produk {
            padding: 50px 0;
            background-color: rgba(255, 255, 255, 0.2);
        }

        .produk-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            padding: 20px;
        }


        .produk-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .produk-card:hover {
            transform: scale(1.05);
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.4);
        }


        .produk-card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .produk-card h2 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .produk-card p {
            font-size: 1rem;
            color: #333;
        }
        #fasilitas h1 {
        font-size: 2.5rem;
        font-weight: bold;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
    }

    #fasilitas .col-md-3 {
        display: flex;
        align-items: stretch;
    }

    #fasilitas .col-md-3 div {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 200px;
    }

    #about {
    background-color: #000000; /* Background hitam penuh tanpa transparansi */
    padding: 80px 0;
    color: white; /* Warna teks putih */
    text-align: justify; /* Teks rata kanan-kiri */
    margin-top: 100px;
    min-height: 100vh; /* Mengambil full height */
}

#about .container {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}

#about .row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}

#about .col-md-6 {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

#about .text-content {
    max-width: 800px;
}

#about .text-content h2 {
    font-size: 2.5rem;
    font-weight: bold;
    color: white;
    margin-bottom: 15px;
}

#about .text-content p {
    font-size: 1.2rem;
    line-height: 1.6;
    color: #ccc;
}

#about .text-content p strong {
    color: #aaa;
}

#about .map-container {
    margin-top: 30px;
}

#about .map-container iframe {
    width: 100%;
    height: 100%;
    border: 0;
    border-radius: 10px;
}

#contact {
    padding: 40px 0;  
    background-color: rgba(0, 0, 0, 0.5);  /* Transparan hitam */
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.container {
    max-width: 1200px;
    width: 100%;
}

h2.text-white {
    color: #fff;
    margin-bottom: 30px;
    font-size: 1.8rem;
}

.row {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.contact-item {
    width: 120px;   /* Ukuran kotak gambar */
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background-color: transparent;
    box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
    margin: 10px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.contact-item img {
    width: 80px;    /* Ukuran gambar */
    height: 80px;
    object-fit: cover;
    display: block;
    margin-bottom: 10px;
}

.mb-4 {
    margin-bottom: 1.5rem !important;
}

footer {
    background-color: #000;  /* Background hitam */
    color: #fff;             /* Warna teks putih */
    padding: 20px 0;         /* Padding atas dan bawah */
    text-align: center;      /* Teks di tengah */
    width: 100%;
    position: relative;
    bottom: 0;
}


    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="Asset/gambar/logo1.png" alt="Logo">
                AL-Bahjah Travel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fasilitas">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <a class="btn btn-login" href="login/login.php">Login</a>
            </div>
        </div>
    </nav>

    <!-- Home Section -->

    <!-- Header Section -->
    <header class="header-section text-center">
        <h1>Selamat Datang di Website Kami</h1>
        <p>Temukan berbagai produk dan layanan terbaik untuk perjalanan Anda bersama AL-Bahjah Travel.</p>
    </header>

    <div class="content" id="home">
        <?php foreach ($homeDataList as $homeData): ?>
            <div class="content-item">
                <img src="<?php echo $homeData['image_url']; ?>" alt="Home Image">
                <div class="text-content">
                    <h1><?php echo $homeData['title']; ?></h1>
                    <p><?php echo $homeData['description']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Produk Section -->
    <section id="produk">
        <div class="container">
            <h1 class="text-center text-white mb-5">Produk</h1>
            <div class="produk-container">
                <?php foreach ($produkDataList as $produk): ?>
                    <div class="produk-card">
                        <img src="<?php echo $produk['image_url']; ?>" alt="<?php echo $produk['title']; ?>">
                        <h2><?php echo $produk['title']; ?></h2>
                        <p><?php echo $produk['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
<section id="fasilitas" style="padding: 50px 0; background-color: rgba(255, 255, 255, 0.2);">
    <div class="container">
        <h1 class="text-center text-white mb-5">Fasilitas</h1>
        <div class="row">
            <?php foreach ($fasilitasDataList as $index => $fasilitas): ?>
                <!-- Set kolom untuk 4 data per baris -->
                <div class="col-md-3 mb-4">
                    <div style="background: rgba(255, 255, 255, 0.8); padding: 15px; border-radius: 10px; box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1); text-align: left;">
                        <h2 style="font-size: 1.5rem; font-weight: bold; color: #3E7B27; margin-bottom: 10px;">
                            <?php echo $fasilitas['nama_fasilitas']; ?>
                        </h2>
                        <p style="font-size: 1rem; line-height: 1.6; color: #333;">
                            <?php echo $fasilitas['deskripsi']; ?>
                        </p>
                    </div>
                </div>
                <!-- Clear row after 4 items -->
                <?php if (($index + 1) % 4 == 0): ?>
                    <div class="w-100"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="about" style="padding: 80px 0; background-color: #000000;">
    <div class="container">
        <h1 class="text-center text-white mb-5">Tentang Kami</h1>
        <div class="row">
            <div class="col-md-6">
                <div class="text-content" style="text-align: justify;">
                    <?php
                    include 'Asset/koneksi/koneksi.php';
                    $sqlAbout = "SELECT * FROM about LIMIT 1";  // Ambil data dari tabel about
                    $resultAbout = $conn->query($sqlAbout);

                    if ($resultAbout && $resultAbout->num_rows > 0) {
                        $aboutData = $resultAbout->fetch_assoc();
                    } else {
                        // Default data jika tidak ada hasil
                        $aboutData = [
                            'nama_perusahaan' => 'AL-Bahjah Travel',
                            'deskripsi' => 'Kami adalah penyedia layanan perjalanan terpercaya dengan komitmen untuk memberikan pengalaman perjalanan yang aman, nyaman, dan tak terlupakan.',
                            'nomor_izin_pihk' => '123456789',
                            'link_peta' => '#'
                        ];
                    }
                    ?>
                    <h2 style="font-size: 2.5rem; font-weight: bold; color: white; margin-bottom: 15px;">
                        <?php echo $aboutData['nama_perusahaan']; ?>
                    </h2>
                    <p style="font-size: 1.2rem; line-height: 1.6; color: #ccc;">
                        <?php echo $aboutData['deskripsi']; ?>
                    </p>
                    <p style="font-size: 1.1rem; color: #aaa; margin-top: 15px;">
                        <strong>Nomor Izin PIHK:</strong> <?php echo $aboutData['nomor_izin_pihk']; ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="map-container" style="width: 100%; height: 400px; background-color: #fff; border-radius: 10px; box-shadow: 2px 2px 8px rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center;">
                    <iframe 
                        src="<?php echo $aboutData['link_peta']; ?>" 
                        style="width: 100%; height: 100%; border: 0; border-radius: 10px;" 
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" style="padding: 40px 0; background-color: rgba(0, 0, 0, 0.5);">
    <div class="container text-center">
        <h2 class="text-white mb-4">Contact Us</h2>
        <div class="row justify-content-center">
            <?php
            include 'Asset/koneksi/koneksi.php';

            $sqlContact = "SELECT * FROM contact";  // Ambil data dari tabel contact
            $resultContact = $conn->query($sqlContact);

            if ($resultContact && $resultContact->num_rows > 0) {
                while ($contactData = $resultContact->fetch_assoc()) {
            ?>
                <div class="col-md-4 col-sm-6 contact-item mb-4">
                    <a href="<?php echo $contactData['nama']; ?>" target="_blank">
                        <img src="Asset/gambar/uploads/<?php echo $contactData['logo']; ?>" alt="Logo" />
                    </a>
                </div>
            <?php
                }
            } else {
                echo "No data found!";
            }
            ?>
        </div>
    </div>
</section>

<footer style="background-color: #000; color: #fff; padding: 20px 0; text-align: center;">
    <div class="container">
        <p style="margin: 0;">Copyright © 2024 KP Universitas Kuningan</p>
    </div>
</footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
// Tutup koneksi
$conn->close();
?>