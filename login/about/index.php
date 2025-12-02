<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

// Ambil data dari tabel about
$query = mysqli_query($conn, "SELECT * FROM about");
if (mysqli_num_rows($query) > 0) {
  $data = mysqli_fetch_assoc($query);
} else {
  $data = null;  // Jika tidak ada data, set sebagai null
}
?>

<section class="section">
  <div class="section-header">
    <h1>About Us</h1>
  </div>
  <div class="card-body">
    <?php if ($data): ?>
      <table class="table table-hover table-striped">
        <thead>
          <tr>
            <th>Field</th>
            <th>Value</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Nama Perusahaan:</td>
            <td><?php echo $data['nama_perusahaan']; ?></td>
            <td><a href="edit-about.php" class="btn btn-primary btn-sm">Edit</a></td>
          </tr>
          <tr>
            <td>Deskripsi Perusahaan:</td>
            <td><?php echo $data['deskripsi']; ?></td>
            <td><a href="edit-about.php" class="btn btn-primary btn-sm">Edit</a></td>
          </tr>
          <tr>
            <td>Nomor Izin PIHK:</td>
            <td><?php echo $data['nomor_izin_pihk']; ?></td>
            <td><a href="edit-about.php" class="btn btn-primary btn-sm">Edit</a></td>
          </tr>
          <tr>
            <td>Link Peta:</td>
            <td><a href="<?php echo $data['link_peta']; ?>" target="_blank"><?php echo $data['link_peta']; ?></a></td>
            <td><a href="edit-about.php" class="btn btn-primary btn-sm">Edit</a></td>
          </tr>
        </tbody>
      </table>
    <?php else: ?>
      <p>Data tidak ditemukan.</p>
    <?php endif; ?>
  </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>
