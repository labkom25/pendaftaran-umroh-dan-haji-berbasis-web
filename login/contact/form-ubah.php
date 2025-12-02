<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $query = mysqli_query($conn, "SELECT * FROM contact WHERE id = $id");
  $data = mysqli_fetch_assoc($query);

  if (!$data) {
    die("Data tidak ditemukan.");
  }
} else {
  header("Location: index.php");
}
?>

<section class="section">
  <div class="section-header">
    <h1>Ubah Contact</h1>
  </div>
  <div class="row">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="proses-ubah.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <div class="form-group">
              <label for="nama">Nama Contact</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $data['nama']; ?>" required>
            </div>
            
            <div class="form-group">
              <label for="logo">Logo (Opsional)</label>
              <input type="file" class="form-control" id="logo" name="logo">
              <small class="text-muted">File harus berupa gambar (jpg, jpeg, png). Kosongkan jika tidak ingin mengganti logo.</small>
              <div class="mt-2">
                <img src="../../Asset/gambar/uploads/<?php echo $data['logo']; ?>" alt="<?php echo $data['nama']; ?>" width="100">
              </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan</button>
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
