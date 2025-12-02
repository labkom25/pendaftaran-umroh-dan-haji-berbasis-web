<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

// Ambil semua data dari tabel contact
$result = mysqli_query($conn, "SELECT * FROM contact");
?>

<section class="section">
  <div class="section-header">
    <h1>Data Contact</h1>
  </div>
  
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover table-striped w-100" id="table-1">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Logo</th>
                  <th>Nama</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_assoc($result)) {
                  echo "
                  <tr>
                    <td>{$no}</td>
                    <td><img src='../../Asset/gambar/uploads/{$data['logo']}' alt='{$data['nama']}' width='50'></td>
                    <td>{$data['nama']}</td>
                    <td>
                      <div class='btn-group'>
                        <a href='form-ubah.php?id={$data['id']}' class='btn btn-primary btn-sm' title='Ubah'>
                          <i class='fas fa-edit'></i> Ubah
                        </a>
                        <a href='proses-hapus.php?id={$data['id']}' class='btn btn-danger btn-sm' title='Hapus' onclick=\"return confirm('Yakin ingin menghapus data {$data['nama']}?');\">
                          <i class='fas fa-trash-alt'></i> Hapus
                        </a>
                      </div>
                    </td>
                  </tr>";
                  $no++;
                }
                ?>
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
<script src="../assets/js/page/modules-datatables.js"></script>
