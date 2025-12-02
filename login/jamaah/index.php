<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';



if (isset($_POST['cari'])) {
  $cari = $_POST['cari'];
} else {
  $cari = "";
}


$result = mysqli_query($conn, "SELECT * FROM jamaah");
?>

<section class="section">
  <div class="section-header d-flex justify-content-between">
    <form class="form-inline" method="POST" action="index.php">
      <div class="form-group">
        <div class="input-group">
          <div class="input-group-addon">
            <i class="glyphicon glyphicon-search"></i>
          </div>
          <input type="text" class="form-control" name="cari" placeholder="Cari ..." autocomplete="off" value="<?php echo $cari; ?>">
        </div>
      </div>
    </form>
  </div>
  <?php
  if (empty($_GET['alert'])) {
    echo "";
  } elseif ($_GET['alert'] == 1) {
    echo "<div class='alert alert-danger alert-dismissible' role='alert'>
            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
              <span aria-hidden='true'>&times;</span>
            </button>
            <strong><i class='glyphicon glyphicon-alert'></i> Gagal!</strong> Terjadi kesalahan.
          </div>";
  } elseif ($_GET['alert'] == 2) {
    echo "<div class='alert alert-success alert-dismissible' role='alert'>
            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
              <span aria-hidden='true'>&times;</span>
            </button>
            <strong><i class='glyphicon glyphicon-ok-circle'></i> Sukses!</strong> Data siswa berhasil disimpan.
          </div>";
  } elseif ($_GET['alert'] == 3) {
    echo "<div class='alert alert-success alert-dismissible' role='alert'>
            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
              <span aria-hidden='true'>&times;</span>
            </button>
            <strong><i class='glyphicon glyphicon-ok-circle'></i> Sukses!</strong> Data siswa berhasil diubah.
          </div>";
  } elseif ($_GET['alert'] == 4) {
    echo "<div class='alert alert-success alert-dismissible' role='alert'>
            <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
              <span aria-hidden='true'>&times;</span>
            </button>
            <strong><i class='glyphicon glyphicon-ok-circle'></i> Sukses!</strong> Data siswa berhasil dihapus.
          </div>";
  }
  ?>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover table-striped w-100" id="table-1">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <h3 class="panel-title">Data Jemaah</h3>

                </div>
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped table-hover">
                      <thead>
                        <tr>
                          <th>No.</th>
                          <th>NIK</th>
                          <th>Nama</th>
                          <th>Tempat, Tanggal Lahir</th>
                          <th>Jenis Kelamin</th>
                          <th>Jenis Paket</th>
                          <th>Alamat</th>
                          <th>No. Telepon</th>
                          <th>Riwayat Kesehatan</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>

                      <tbody>
                        <?php
                        /* Pagination */
                        $batas = 10;

                        if (isset($cari)) {
                          $jumlah_record = mysqli_query($conn, "SELECT * FROM jamaah
                                                    WHERE nik LIKE '%$cari%' OR nama LIKE '%$cari%'")
                            or die('Ada kesalahan pada query jumlah_record: ' . mysqli_error($conn));
                        } else {
                          $jumlah_record = mysqli_query($conn, "SELECT * FROM jamaah")
                            or die('Ada kesalahan pada query jumlah_record: ' . mysqli_error($conn));
                        }

                        $jumlah  = mysqli_num_rows($jumlah_record);
                        $halaman = ceil($jumlah / $batas);
                        $page    = (isset($_GET['hal'])) ? (int)$_GET['hal'] : 1;
                        $mulai   = ($page - 1) * $batas;
                        /*-------------------------------------------------------------------*/
                        $no = 1;
                        if (isset($cari)) {
                          $query = mysqli_query($conn, "SELECT * FROM jamaah
                                            WHERE nik LIKE '%$cari%' OR nama LIKE '%$cari%' 
                                            ORDER BY nik DESC LIMIT $mulai, $batas")
                            or die('Ada kesalahan pada query Jemaah: ' . mysqli_error($conn));
                        } else {
                          $query = mysqli_query($conne, "SELECT * FROM jamaah
                                            ORDER BY nik DESC LIMIT $mulai, $batas")
                            or die('Ada kesalahan pada query Jemaah: ' . mysqli_error($conn));
                        }

                        while ($data = mysqli_fetch_assoc($query)) {

                          $tanggal        = $data['tanggal_lahir'];
                          $tgl            = explode('-', $tanggal);
                          $tanggal_lahir  = $tgl[2] . "-" . $tgl[1] . "-" . $tgl[0];

                          echo "  <tr>
                      <td width='50' class='center'>$no</td>
                      <td width='60'>$data[nik]</td>
                      <td width='150'>$data[nama]</td>
                      <td width='180'>$data[tempat_lahir], $tanggal_lahir</td>
                      <td width='120'>$data[jenis_kelamin]</td>
                      <td width='120'>$data[paket]</td>
                      <td width='200'>$data[alamat]</td>
                      <td width='80'>$data[no_telepon]</td>
                      <td width='150'>$data[kesehatan]</td>

                      <td width='100'>
                        ";

                        ?>
                          <div class="btn-group">
                            <a data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary btn-sm" href="form-ubah.php?id=<?php echo $data['nik']; ?>">
                              <i class="fas fa-edit"></i> Ubah
                            </a>
                            <a data-toggle=" tooltip" data-placement="top" title="Hapus" class="btn btn-danger btn-sm" href="proses-hapus.php?id=<?php echo $data['nik']; ?>" onclick="return confirm('Anda yakin ingin menghapus data <?php echo $data['nama']; ?>?');">
                              <i class="fas fa-trash-alt"></i> Hapus
                            </a>
                          </div>
                        <?php
                          echo "
                        </div>
                      </td>
                    </tr>";
                          $no++;
                        }
                        ?>
                      </tbody>
                    </table>
                    <?php
                    if (empty($_GET['hal'])) {
                      $halaman_aktif = '1';
                    } else {
                      $halaman_aktif = $_GET['hal'];
                    }
                    ?>

                    <a>
                      Halaman <?php echo $halaman_aktif; ?> dari <?php echo $halaman; ?> |
                      Total <?php echo $jumlah; ?> data
                    </a>

                    <nav>
                      <ul class="pagination pull-right">
                        <!-- Button untuk halaman sebelumnya -->
                        <?php
                        if ($halaman_aktif <= '1') { ?>
                          <li class="disabled">
                            <a href="" aria-label="Previous">
                              <span aria-hidden="true">&laquo;</span>
                            </a>
                          </li>
                        <?php
                        } else { ?>
                          <li>
                            <a href="?hal=<?php echo $page - 1 ?>" aria-label="Previous">
                              <span aria-hidden="true">&laquo;</span>
                            </a>
                          </li>
                        <?php
                        }
                        ?>

                        <!-- Link halaman 1 2 3 ... -->
                        <?php
                        for ($x = 1; $x <= $halaman; $x++) { ?>
                          <li class="">
                            <a href="?hal=<?php echo $x ?>"><?php echo $x ?></a>
                          </li>
                        <?php
                        }
                        ?>

                        <!-- Button untuk halaman selanjutnya -->
                        <?php
                        if ($halaman_aktif >= $halaman) { ?>
                          <li class="disabled">
                            <a href="" aria-label="Next">
                              <span aria-hidden="true">&raquo;</span>
                            </a>
                          </li>
                        <?php
                        } else { ?>
                          <li>
                            <a href="?hal=<?php echo $page + 1 ?>" aria-label="Next">
                              <span aria-hidden="true">&raquo;</span>
                            </a>
                          </li>
                        <?php
                        }
                        ?>
                      </ul>
                    </nav>
                  </div>
                </div>
              </div>
            </table>
          </div>
        </div>
      </div>
    </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>
<!-- Page Specific JS File -->
<?php
if (isset($_SESSION['info'])) :
  if ($_SESSION['info']['status'] == 'success') {
?>
    <script>
      iziToast.success({
        title: 'Sukses',
        message: `<?= $_SESSION['info']['message'] ?>`,
        position: 'topCenter',
        timeout: 5000
      });
    </script>
  <?php
  } else {
  ?>
    <script>
      iziToast.error({
        title: 'Gagal',
        message: `<?= $_SESSION['info']['message'] ?>`,
        timeout: 5000,
        position: 'topCenter'
      });
    </script>
<?php
  }

  unset($_SESSION['info']);
  $_SESSION['info'] = null;
endif;
?>
<script src="../assets/js/page/modules-datatables.js"></script>