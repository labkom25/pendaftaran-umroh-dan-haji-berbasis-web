<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM home ORDER BY created_at DESC");
?>

<section class="section">
  <div class="section-header d-flex justify-content-between">
    <h1>Data Home</h1>
    <a href="form-tambah.php" class="btn btn-primary">Tambah Data</a>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover table-striped w-100">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Title</th>
                  <th>Description</th>
                  <th>Image</th>
                  <th>Created At</th>
                  <th>Updated At</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) : ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><img src="../../<?= htmlspecialchars($row['image_url']); ?>" alt="Image" width="100"></td>
                    <td><?= htmlspecialchars($row['created_at']); ?></td>
                    <td><?= htmlspecialchars($row['updated_at']); ?></td>
                    <td>
                      <a href="form-ubah.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                      <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>