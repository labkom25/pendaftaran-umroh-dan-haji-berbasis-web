<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM about WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}
?>

<section class="section">
  <div class="section-header">
    <h1>Ubah Data About</h1>
  </div>
  <div class="row">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="proses-ubah-about.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <div class="form-group">
              <label for="nama_perusahaan">Nama Perusahaan</label>
              <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" value="<?php echo $data['nama_perusahaan']; ?>" required>
            </div>
            
            <div class="form-group">
              <label for="deskripsi">Deskripsi Perusahaan</label>
              <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo $data['deskripsi']; ?></textarea>
            </div>
            
            <div class="form-group">
              <label for="nomor_izin_pihk">Nomor Izin PIHK</label>
              <input type="text" class="form-control" id="nomor_izin_pihk" name="nomor_izin_pihk" value="<?php echo $data['nomor_izin_pihk']; ?>" required>
            </div>
            
            <div class="form-group">
              <label for="link_peta">Link Peta</label>
              <input type="url" class="form-control" id="link_peta" name="link_peta" value="<?php echo $data['link_peta']; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
