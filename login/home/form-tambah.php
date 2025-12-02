<?php
require_once '../layout/_top.php';
require_once '../layout/_top.php';
?>

<section class="section">
  <div class="section-header">
    <h1>Tambah Data Home</h1>
  </div>

  <form action="proses-simpan.php" method="POST" enctype="multipart/form-data">
    <div class="card">
      <div class="card-body">
        <div class="form-group">
          <label>Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="form-group">
          <label>Image</label>
          <input type="file" name="image_url" class="form-control" accept="image/*" required>
        </div>
      </div>
      <div class="card-footer text-right">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </div>
  </form>
</section>

<?php
require_once '../layout/_bottom.php';
?>