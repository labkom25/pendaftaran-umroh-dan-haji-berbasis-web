<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

// Pastikan ID diterima melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query untuk mengambil data berdasarkan ID
    $sql = "SELECT * FROM produk WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Cek apakah data ditemukan
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        // Jika data tidak ditemukan, arahkan ke halaman index
        echo "<script>alert('Data tidak ditemukan'); window.location.href = 'index.php';</script>";
        exit;
    }
} else {
    // Jika ID tidak diterima, arahkan ke halaman index
    echo "<script>alert('ID tidak valid'); window.location.href = 'index.php';</script>";
    exit;
}
?>

<section class="section">
  <div class="section-header">
    <h1>Ubah Data Produk</h1>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form action="proses-ubah.php" method="POST" enctype="multipart/form-data">
            <!-- Mengirimkan ID sebagai hidden input -->
            <input type="hidden" name="id" value="<?= $row['id']; ?>">

            <div class="form-group">
              <label for="nama_produk">Nama Produk</label>
              <input type="text" class="form-control" name="nama_produk" id="nama_produk" value="<?= $row['nama_produk']; ?>" required>
            </div>

            <div class="form-group">
              <label for="jenis_produk">Jenis Produk</label>
              <select class="form-control" name="jenis_produk" id="jenis_produk" required>
                <option value="Promo" <?= ($row['jenis_produk'] == 'Promo') ? 'selected' : ''; ?>>Promo/Qonaah</option>
                <option value="Reguler" <?= ($row['jenis_produk'] == 'Reguler') ? 'selected' : ''; ?>>Reguler</option>
                <option value="Bersama Buya Yahya" <?= ($row['jenis_produk'] == 'Bersama Buya Yahya') ? 'selected' : ''; ?>>Bersama Buya Yahya</option>
                <option value="Plus" <?= ($row['jenis_produk'] == 'Plus') ? 'selected' : ''; ?>>Plus</option>
                <option value="Ramadhan" <?= ($row['jenis_produk'] == 'Ramadhan') ? 'selected' : ''; ?>>Ramadhan</option>
                <option value="Haji" <?= ($row['jenis_produk'] == 'Haji') ? 'selected' : ''; ?>>Haji</option>
                <option value="Badal" <?= ($row['jenis_produk'] == 'Badal') ? 'selected' : ''; ?>>Badal</option>
                <option value="Wisata Religi" <?= ($row['jenis_produk'] == 'Wisata Religi') ? 'selected' : ''; ?>>Wisata Religi</option>
              </select>
            </div>

            <div class="form-group">
              <label for="klasifikasi_produk">Klasifikasi Produk</label>
              <select class="form-control" name="klasifikasi_produk" id="klasifikasi_produk" required>
                <option value="Sakinah" <?= ($row['klasifikasi_produk'] == 'Sakinah') ? 'selected' : ''; ?>>Sakinah</option>
                <option value="Mawadah" <?= ($row['klasifikasi_produk'] == 'Mawadah') ? 'selected' : ''; ?>>Mawadah</option>
                <option value="Warohmah" <?= ($row['klasifikasi_produk'] == 'Warohmah') ? 'selected' : ''; ?>>Warohmah</option>
              </select>
            </div>

            <div class="form-group">
              <label for="jenis_kamar">Jenis Kamar</label>
              <select class="form-control" name="jenis_kamar" id="jenis_kamar" required>
                <option value="Double" <?= ($row['jenis_kamar'] == 'Double') ? 'selected' : ''; ?>>Double (1 Kamar 2 Orang)</option>
                <option value="Triple" <?= ($row['jenis_kamar'] == 'Triple') ? 'selected' : ''; ?>>Triple (1 Kamar 3 Orang)</option>
                <option value="Quard" <?= ($row['jenis_kamar'] == 'Quard') ? 'selected' : ''; ?>>Quard (1 Kamar 3 Orang)</option>
              </select>
            </div>

            <div class="form-group">
              <label for="image">Foto Produk</label>
              <input type="file" class="form-control-file" name="image" id="image" accept="image/*">
              <img src="<?= $row['image_url']; ?>" alt="Existing Image" style="width: 100px; height: auto;">
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Ubah Produk</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>
