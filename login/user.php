<!DOCTYPE html>
<html>

<head>
  <title>Form Pendaftaran Haji</title>
  <style>
    /* CSS untuk memusatkan h1 di tengah halaman */
    body h1 {

      text-align: center;
      /* Memastikan teks di tengah */
    }


    /* CSS untuk styling form (Anda bisa menyesuaikan) */
    label {
      display: block;
      margin-bottom: 5px;

    }

    input[type="text"],
    input[type="date"],
    input[type="tel"],
    input[type="email"],
    select,
    textarea {
      width: 100%;
      padding: 8px;
      margin-bottom: 10px;
      box-sizing: border-box;

    }

    button[type="button"] {
      background-color: #4CAF50;
      color: white;
      padding: 10px 15px;
      border: none;
      cursor: pointer;
      text-align: right;
    }

    button[type="button"] {
      background-color: #4CAF50;
      color: white;
      padding: 10px 15px;
      border: none;
      cursor: pointer;
    }

    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      padding: 10px 15px;
      border: none;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <h1>Form Pendaftaran Haji dan Umroh</h1>
  <button type="button" onclick="window.history.back();">LogOut</button>

  <?php
  // Koneksi ke database
  $servername = "localhost"; // Ganti dengan nama server database Anda
  $username = "root"; // Ganti dengan username database Anda
  $password = ""; // Ganti dengan password database Anda
  $dbname = "travel"; // Ganti dengan nama database Anda

  $conn = new mysqli($servername, $username, $password, $dbname);

  if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
  }

  // Cek apakah form telah di-submit
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form;
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_telepon = $_POST['no_telepon'];
    $paspor = $_POST['paspor'];
    $kesehatan = $_POST['kesehatan'];
    $bpjs = $_POST['bpjs'];
    $paket = $_POST['paket'];
    $klasifikasi = $_POST['klasifikasi'];
    $kamar = $_POST['kamar'];
    $umrohke = $_POST['umrohke'];
    $jadwal = $_POST['jadwal'];
    $dp = $_FILES['dp']['name'];
    $handling = $_POST['handling'];
    $exp = $_POST['exp'];
    $referensi = $_POST['referensi'];



    // Masukkan data ke database
    $sql = "INSERT INTO jamaah (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telepon, paspor, kesehatan, bpjs, paket, klasifikasi, kamar, umrohke, jadwal, dp, handling, exp, referensi)
    VALUES ('$nik', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$alamat', '$no_telepon', '$paspor', '$kesehatan', '$bpjs', '$paket', '$klasifikasi', '$kamar', '$umrohke', '$jadwal', '$dp', '$handling', '$exp', '$referensi')";

    if ($conn->query($sql) === TRUE) {
      echo "Data ";
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
    // Upload foto
    $target_dir = "uploads/"; // Folder untuk menyimpan foto
    $target_file = $target_dir . basename($_FILES["dp"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi file
    if (
      $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
      && $imageFileType != "gif"
    ) {
      echo "Maaf, hanya file JPG, PNG, JPEG, dan GIF yang diperbolehkan.";
      $uploadOk = 0; 
    }

    // Upload file jika validasi berhasil
    if ($uploadOk == 0) {
      echo "Maaf, foto gagal diupload.";
    } else {
      if (move_uploaded_file($_FILES["dp"]["tmp_name"], $target_file)) {
        echo "Terkirim.";
      } else {
        echo "Maaf, terjadi kesalahan saat upload foto.";
      }
    }
  }
  ?>

<form action="user.php" method="post" enctype="multipart/form-data">
    <h2>Data Pendaftaran</h2>

    <label for="nik">No KTP :</label>
    <input type="text" id="nik" name="nik">

    <label for="nama">Nama :</label>
    <input type="text" id="nama" name="nama">

    <label for="tempat_lahir">Tempat Lahir :</label>
    <input type="text" id="tempat_lahir" name="tempat_lahir">

    <label for="tanggal_lahir">Tanggal Lahir :</label>
    <input type="date" name="tanggal_lahir" id="tanggal_lahir" required><br><br>

    <label for="jenis_kelamin">Jenis Kelamin :</label>
    <select id="jenis_kelamin" name="jenis_kelamin">
      <option value="pria">Pria</option>
      <option value="wanita">Wanita</option>
    </select>

    <label for="alamat">Alamat :</label>
    <input type="text" id="alamat" name="alamat">

    <label for="no_telepon">No Telepon :</label>
    <input type="text" id="no_telepon" name="no_telepon">

    <label for="paspor">No Paspor :</label>
    <input type="text" id="paspor" name="paspor">

    <label for="exp">sudah memiliki visa? :</label>
    <input type="text" id="exp" name="exp">

    <label for="kesehatan">Riwayat Penyakit :</label>
    <input type="text" id="kesehatan" name="kesehatan">

    <label for="bpjs">No BPJS kesehatan :</label>
    <input type="text" id="bpjs" name="bpjs">

    <label for="paket">Jenis Paket :</label>
    <select id="paket" name="paket">
      <option value=""></option>
      <option value="Promo">Promo/Qonaah</option>
      <option value="Reguler">Reguler</option>
      <option value="Bersama Buya Yahya">Bersama Buya Yahya</option>
      <option value="Plus">Plus</option>
      <option value="Ramadhan">Ramadhan</option>
      <option value="Haji">Haji</option>
      <option value="Badal">Badal</option>
      <option value="Wisata Religi">Wisata Religi</option>
    </select>

    <label for="klasifikasi">Klasifikasi Paket :</label>
    <select id="klasifikasi" name="klasifikasi">
      <option value="Sakinah">Sakinah</option>
      <option value="Mawadah">Mawadah</option>
      <option value="Warohmah">Warohmah</option>
    </select>

    <label for="paket">Pilih Jenis Kamar :</label>
    <select id="kamar" name="kamar">
      <option value="Single">Single(1 Kamar 1 Orang)</option>
      <option value="Double">Double (1 Kamar 2 Orang)</option>
      <option value="Triple">Triple (1 Kamar 3 Orang)</option>
      <option value="Quard">Quard (1 Kamar 3 Orang)</option>
    </select>

    <label for="umrohke">umroh ke berapa :</label>
    <input type="text" id="umrohke" name="umrohke">

    <label for="jadwal">Tanggal Pendaftaran:</label>
    <input type="date" name="jadwal" id="jadwal" required><br><br>

    <h3>Kirim Uang Muka (dp) ke nomor rekening 2038936157</h3>


    <label for="dp">Kirim Bukti Transfer :</label>
    <input type="file" id="dp" name="dp">



    <label for="handling">Alamat E-mail aktif :</label>
    <input type="text" id="handling" name="handling">



    <label for="referensi">referensi :</label>
    <input type="text" id="referensi" name="referensi">

    <!-- Tombol Kembali -->
    <button type="button" onclick="window.history.back();">Kembali</button>

    <input type="submit" value="Submit" name="submit">
  </form>
</body>

</html>