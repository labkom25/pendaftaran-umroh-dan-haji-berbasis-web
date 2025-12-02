<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

// Cek apakah ID tersedia
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $sql = "SELECT * FROM fasilitas WHERE id = $id";
  $result = mysqli_query($conn, $sql);

  // Jika data ditemukan, ambil data
  if (mysqli_num_rows($result) === 1) {
    $data = mysqli_fetch_assoc($result);
  } else {
    echo "<script>
                alert('Data fasilitas tidak ditemukan!');
                window.location.href = 'index.php';
              </script>";
    exit();
  }
} else {
  header('Location: index.php');
  exit();
}
?>

<section class="section">
  <div class="section-header">
    <h1>Ubah Fasilitas</h1>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form action="proses-ubah.php" method="POST">
            <!-- Hidden field for ID -->
            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <div class="form-group">
              <label for="nama_fasilitas">Nama Fasilitas</label>
              <input type="text" class="form-control" name="nama_fasilitas" id="nama_fasilitas"
                value="<?= htmlspecialchars($data['nama_fasilitas'], ENT_QUOTES); ?>" required>
            </div>

            <div class="form-group">
              <label for="deskripsi">Deskripsi</label>
              <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi'], ENT_QUOTES); ?></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>