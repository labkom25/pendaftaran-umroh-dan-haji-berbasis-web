<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

$nik = $_GET['nik'];
$query = mysqli_query($conn, "SELECT * FROM jamaah WHERE nik='$nik'");
?>

<section class="section">
  <div class="section-header d-flex justify-content-between">
    <h1>Ubah Data Jamaah</h1>
    <a href="./index.php" class="btn btn-light">Kembali</a>
  </div>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <!-- // Form -->
          <?php
          if (isset($_GET['id'])) {
            $nik   = $_GET['id'];
            $query = mysqli_query($conn, "SELECT * FROM jamaah WHERE nik='$nik'") or die('Query Error : ' . mysqli_error($conn));
            while ($data  = mysqli_fetch_assoc($query)) {
              $nik           = $data['nik'];
              $nama          = $data['nama'];
              $tempat_lahir  = $data['tempat_lahir'];

              $tanggal       = $data['tanggal_lahir'];
              $tgl           = explode('-', $tanggal);
              $tanggal_lahir = $tgl[2] . "-" . $tgl[1] . "-" . $tgl[0];

              $jenis_kelamin = $data['jenis_kelamin'];
              $paket         = $data['paket'];
              $alamat        = $data['alamat'];
              $no_telepon    = $data['no_telepon'];
              $kesehatan     = $data['kesehatan'];
              $klasifikasi   = $data['klasifikasi'];
              $kamar         = $data['kamar'];

              $umrohke        = $data['umrohke'];

              $jadwalb       = $data['jadwal'];
              $jdwl          = explode('-', $jadwalb);
              $jadwal         = $jdwl[2] . "-" . $jdwl[1] . "-" . $jdwl[0];

              $referensi      = $data['referensi'];
              $dp            = $data['dp'];
              $handling      = $data['handling'];

              $paspor        = $data['paspor'];
              $exp           = $data['exp'];
              $bpjs          = $data['bpjs'];
            }
          }
          ?>
          <div class="panel panel-default">
            <div class="panel-body">
              <form class="form-horizontal" method="POST" action="proses-ubah.php">

                <!-- Pemisah dengan latar belakang hijau -->
                <div class="separator green-separator">
                  <span>Data Pribadi</span>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">NIK</label>
                  <div class="col-sm-2">
                    <input type="text" class="form-control" name="nik" value="<?php echo $nik; ?>" readonly>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Nama Jamaah</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="nama" autocomplete="off" value="<?php echo $nama; ?>" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Tempat Lahir</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="tempat_lahir" autocomplete="off" value="<?php echo $tempat_lahir; ?>" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Tanggal Lahir</label>
                  <div class="col-sm-2">
                    <div class="input-group">
                      <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="tanggal_lahir" autocomplete="off" value="<?php echo $tanggal_lahir; ?>" required>
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-calendar"></i>
                      </span>
                    </div>
                  </div>
                </div>


                <div class="form-group">
                  <label class="col-sm-2 control-label">Jenis Kelamin</label>
                  <div class="col-sm-4">
                    <?php
                    if ($jenis_kelamin == 'Laki-laki') { ?>
                      <label class="radio-inline">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" checked> Laki-laki
                      </label>

                      <label class="radio-inline">
                        <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
                      </label>
                    <?php
                    } else { ?>
                      <label class="radio-inline">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
                      </label>

                      <label class="radio-inline">
                        <input type="radio" name="jenis_kelamin" value="Perempuan" checked> Perempuan
                      </label>
                    <?php
                    }
                    ?>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Alamat</label>
                  <div class="col-sm-3">
                    <textarea class="form-control" name="alamat" rows="3" required><?php echo $alamat; ?></textarea>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">No. Telepon</label>
                  <div class="col-sm-2">
                    <input type="text" class="form-control" name="no_telepon" autocomplete="off" maxlength="12" onKeyPress="return goodchars(event,'0123456789',this)" value="<?php echo $no_telepon; ?>" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Riwayat Kesehatan</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="kesehatan" autocomplete="off" value="<?php echo $kesehatan; ?>">
                  </div>
                </div>

                <!-- Pemisah dengan latar belakang hijau -->
                <div class="separator green-separator">
                  <span>Program Yang Dipilih</span>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Pilih Paket</label>
                  <div class="col-sm-3">
                    <select class="form-control" name="paket" placeholder="Jenis Paket" required>
                      <option value="<?php echo $paket; ?>"><?php echo $paket; ?></option>
                      <option value="Promo">Promo/Qonaah</option>
                      <option value="Reguler">Reguler</option>
                      <option value="Bersama Buya Yahya">Bersama Buya Yahya</option>
                      <option value="Plus">Plus</option>
                      <option value="Ramadhan">Ramadhan</option>
                      <option value="Haji">Haji</option>
                      <option value="Badal">Badal</option>
                      <option value="Wisata Religi">Wisata Religi</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Klasifikasi Paket</label>
                  <div class="col-sm-3">
                    <select class="form-control" name="klasifikasi" placeholder="Pilih Jenis Paket" required>
                      <option value="<?php echo $klasifikasi; ?>"><?php echo $klasifikasi; ?></option>
                      <option value="Sakinah">Sakinah</option>
                      <option value="Mawadah">Mawadah</option>
                      <option value="Warohmah">Warohmah</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Jenis Kamar</label>
                  <div class="col-sm-3">
                    <select class="form-control" name="kamar" placeholder="Pilih Jenis Kamar" required>
                      <option value="<?php echo $kamar; ?>"><?php echo $kamar; ?></option>
                      <option value="Double">Double (1 Kamar 2 Orang)</option>
                      <option value="Triple">Triple (1 Kamar 3 Orang)</option>
                      <option value="Quard">Quard (1 Kamar 3 Orang)</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Umroh Ke-</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="umrohke" autocomplete="off" value="<?php echo $umrohke; ?>">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Tanggal Berangkat</label>
                  <div class="col-sm-2">
                    <div class="input-group">
                      <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="jadwal" autocomplete="off" value="<?php echo $jadwal; ?>" required>
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-calendar"></i>
                      </span>
                    </div>
                  </div>
                </div>


                <div class="form-group">
                  <label class="col-sm-2 control-label">Referensi</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="referensi" autocomplete="off" value="<?php echo $referensi; ?>">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Uang Muka (DP) Rp.</label>
                  <div class="col-sm-3">
                    
                    <input type="text" class="form-control" name="dp" autocomplete="off" value="<?php echo number_format($dp, 2, ',', '.'); ?>"> <!-- Format angka untuk DP -->
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Biaya Handling Rp.</label>
                  <div class="col-sm-3">
                    <!-- Tambahkan number_format untuk menampilkan format angka dengan pemisah ribuan -->
                    <input type="text" class="form-control" name="handling" autocomplete="off" value="<?php echo number_format($handling, 2, ',', '.'); ?>"> <!-- Format angka untuk Handling -->
                  </div>
                </div>

                <!-- Pemisah dengan latar belakang hijau -->
                <div class="separator green-separator">
                  <span>Berkas Pendukung</span>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">No Paspor</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="paspor" autocomplete="off" value="<?php echo $paspor; ?>">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Expired</label>
                  <div class="col-sm-2">
                    <div class="input-group">
                      <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="exp" autocomplete="off" value="<?php echo $exp; ?>" required>
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-calendar"></i>
                      </span>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">No BPJS Kesehatan</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="bpjs" autocomplete="off" value="<?php echo $bpjs; ?>">
                  </div>
                </div>




                <hr />
                <div class="form-group">
                  <div class="col-sm-offset-2 col-sm-10">
                    <input type="submit" class="btn btn-info btn-submit" name="simpan" value="Simpan">
                    <a href="index.php" class="btn btn-default btn-reset">Batal</a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>