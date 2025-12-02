<?php
require_once '../layout/_top.php';
?>

<section class="section">
  <div class="section-header">
    <h1>Tambah Data Produk</h1>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form action="proses-simpan.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
              <label for="title">Judul Produk</label>
              <input type="text" class="form-control" name="title" id="title" required>
            </div>

            <div class="form-group">
              <label for="description">Deskripsi Produk</label>
              <textarea class="form-control" name="description" id="description" rows="5" required></textarea>
            </div>

            <div class="form-group">
              <label for="image">Foto Produk</label>
              <input type="file" name="image" class="form-control-file" id="image" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Tambah Produk</button>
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