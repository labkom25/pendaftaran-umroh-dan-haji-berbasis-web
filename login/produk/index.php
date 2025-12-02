<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

// Query untuk mengambil semua data produk
$sql = "SELECT * FROM produk";
$result = mysqli_query($conn, $sql);
?>

<section class="section">
  <div class="section-header d-flex justify-content-between">
    <h1>Data Produk</h1>
    <a href="form-tambah.php" class="btn btn-primary">Tambah Produk</a>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul Produk</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
              ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['title']); ?></td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td>
                      <img src="../../<?= htmlspecialchars($row['image_url']); ?>"
                        alt="<?= htmlspecialchars($row['title']); ?>"
                        style="width: 100px; height: auto;">
                    </td>
                    <td>
                      <a href="form-ubah.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                      <a href="proses-hapus.php?id=<?= $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                  </tr>
                <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="5" class="text-center">Tidak ada data produk</td>
                </tr>
              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>