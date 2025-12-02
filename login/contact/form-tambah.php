<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';
?>

<section class="section">
  <div class="section-header">
    <h1>Tambah Contact</h1>
  </div>
  <div class="row">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="proses-simpan.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <label for="nama">Nama Contact</label>
              <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="form-group">
              <label for="logo">Logo</label>
              <input type="file" class="form-control" id="logo" name="logo" required>
              <small class="text-muted">File harus berupa gambar (jpg, jpeg, png).</small>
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
