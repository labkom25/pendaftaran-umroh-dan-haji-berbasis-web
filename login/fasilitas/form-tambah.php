<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';
?>

<section class="section">
  <div class="section-header">
    <h1>Tambah Fasilitas</h1>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form action="proses-simpan.php" method="POST">
            <div class="form-group">
              <label for="nama_fasilitas">Nama Fasilitas</label>
              <input type="text" class="form-control" name="nama_fasilitas" id="nama_fasilitas" required>
            </div>

            <div class="form-group">
              <label for="deskripsi">Deskripsi</label>
              <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Tambah Fasilitas</button>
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