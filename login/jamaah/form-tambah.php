<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';
?>

<section class="section">
  <div class="section-header d-flex justify-content-between">
    <h1>Tambah Data Jamaah</h1>
    <a href="./index.php" class="btn btn-light">Kembali</a>
  </div>
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <!-- // Form -->
          <div class="panel panel-default">
            <div class="panel-body">
              <form class="form-horizontal" method="POST" action="proses-simpan.php">
                <div class="form-group">
                  <label class="col-sm-2 control-label">No KTP</label>
                  <div class="col-sm-2">
                    <input type="text" class="form-control" name="nik" maxlength="20" autocomplete="off" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Nama</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="nama" autocomplete="off" required>
                  </div>
                </div>


                <div class="form-group">
                  <label class="col-sm-2 control-label">Tempat Lahir</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="tempat_lahir" autocomplete="off" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Tanggal Lahir</label>
                  <div class="col-sm-2">
                    <div class="input-group">
                      <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="tanggal_lahir" autocomplete="off" required>
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-calendar"></i>
                      </span>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Jenis Kelamin</label>
                  <div class="col-sm-4">
                    <label class="radio-inline">
                      <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
                    </label>

                    <label class="radio-inline">
                      <input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
                    </label>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Alamat</label>
                  <div class="col-sm-3">
                    <textarea class="form-control" name="alamat" rows="3" required></textarea>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">No. Telepon</label>
                  <div class="col-sm-2">
                    <input type="text" class="form-control" name="no_telepon" autocomplete="off" maxlength="12" onKeyPress="return goodchars(event,'0123456789',this)" required>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Riwayat Kesehatan</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="kesehatan" autocomplete="off">
                  </div>
                </div>

                <!-- Pemisah dengan latar belakang hijau -->
                <div class="separator green-separator">
                  <span>Program Yang Dipilih</span>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Jenis Paket</label>
                  <div class="col-sm-3">
                    <select class="form-control" name="paket" placeholder="Jenis Paket" required>
                      <option value=""></option>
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
                    <select class="form-control" name="klasifikasi" placeholder="pilih Klasifikasi Jenis Paket" required>
                      <option value=""></option>
                      <option value="Sakinah">Sakinah</option>
                      <option value="Mawadah">Mawadah</option>
                      <option value="Warohmah">Warohmah</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Jenis Kamar</label>
                  <div class="col-sm-3">
                    <select class="form-control" name="kamar" placeholder="pilih Jenis Kamar" required>
                      <option value=""></option>
                      <option value="Double">Double (1 Kamar 2 Orang)</option>
                      <option value="Triple">Triple (1 Kamar 3 Orang)</option>
                      <option value="Quard">Quard (1 Kamar 3 Orang)</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Umroh Ke</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="umrohke" autocomplete="off">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Tanggal Berangkat</label>
                  <div class="col-sm-2">
                    <div class="input-group">
                      <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="jadwal" autocomplete="off" required>
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-calendar"></i>
                      </span>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Referensi</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="referensi" autocomplete="off">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Uang Muka (DP)</label>
                  <div class="col-sm-3">
                    <input type="number" class="form-control" name="dp" autocomplete="off">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Email</label>
                  <div class="col-sm-3">
                    <input type="text" class="form-control" name="handling" autocomplete="off">
                  </div>
                </div>

                <!-- Pemisah dengan latar belakang hijau -->
                <div class="separator green-separator">
                  <span>Berkas Pendukung</span>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">No Paspor</label>
                  <div class="col-sm-3">
                    <input type="number" class="form-control" name="paspor" autocomplete="off">
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Expired</label>
                  <div class="col-sm-2">
                    <div class="input-group">
                      <input type="text" class="form-control date-picker" data-date-format="dd-mm-yyyy" name="exp" autocomplete="off" required>
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-calendar"></i>
                      </span>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">No BPJS Kesehatan</label>
                  <div class="col-sm-3">
                    <input type="number" class="form-control" name="bpjs" autocomplete="off">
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
            </div> <!-- /.panel-body -->
          </div>
        </div>
      </div>
    </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>