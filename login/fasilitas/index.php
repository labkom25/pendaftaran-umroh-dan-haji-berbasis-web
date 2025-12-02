<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

// Query untuk mengambil semua data fasilitas
$sql = "SELECT * FROM fasilitas";
$result = mysqli_query($conn, $sql);
?>

<section class="section">
  <div class="section-header d-flex justify-content-between">
    <h1>Data Fasilitas</h1>
    <a href="form-tambah.php" class="btn btn-primary">Tambah Fasilitas</a>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Fasilitas</th>
                <th>Deskripsi</th>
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
                    <td><?= htmlspecialchars($row['nama_fasilitas']); ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                    <td>
                      <a href="form-ubah.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                      <a href="proses-hapus.php?id=<?= $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus fasilitas ini?');">Hapus</a>
                    </td>
                  </tr>
                <?php
                }
              } else {
                ?>
                <tr>
                  <td colspan="4" class="text-center">Tidak ada data fasilitas</td>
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