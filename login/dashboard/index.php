<?php
require_once '../layout/_top.php';
require_once '../../Asset/koneksi/koneksi.php';

$jamaah = mysqli_query($conn, "SELECT COUNT(*) FROM jamaah");
$home = mysqli_query($conn, "SELECT COUNT(*) FROM home");
$produk = mysqli_query($conn, "SELECT COUNT(*) FROM produk");
$fasilitas = mysqli_query($conn, "SELECT COUNT(*) FROM fasilitas");
$contact = mysqli_query($conn, "SELECT COUNT(*) FROM contact");
$about = mysqli_query($conn, "SELECT COUNT(*) FROM about");

$total_jamaah = mysqli_fetch_array($jamaah)[0];
$total_home = mysqli_fetch_array($home)[0];
$total_produk = mysqli_fetch_array($produk)[0];
$total_fasilitas = mysqli_fetch_array($fasilitas)[0];
$total_contact = mysqli_fetch_array($contact)[0];
$total_about = mysqli_fetch_array($about)[0];
?>

<section class="section">
  <div class="section-header">
    <h1>Dashboard</h1>
  </div>
  <div class="column">
    <div class="row">
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon bg-primary">
            <i class="far fa-user"></i>
          </div>
          <div class="card-wrap">
            <div class="card-header">
              <h4>Total Jamaah</h4>
            </div>
            <div class="card-body">
              <?= $total_jamaah ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon bg-danger">
            <i class="far fa-user"></i>
          </div>
          <div class="card-wrap">
            <div class="card-header">
              <h4>Total Home</h4>
            </div>
            <div class="card-body">
              <?= $total_home ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon bg-secondary">
            <i class="far fa-user"></i>
          </div>
          <div class="card-wrap">
            <div class="card-header">
              <h4>Total produk</h4>
            </div>
            <div class="card-body">
              <?= $total_produk ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">

      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon bg-info">
            <i class="far fa-file"></i>
          </div>
          <div class="card-wrap">
            <div class="card-header">
              <h4>Total fasilitas</h4>
            </div>
            <div class="card-body">
              <?= $total_fasilitas ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon bg-warning">
            <i class="far fa-file"></i>
          </div>
          <div class="card-wrap">
            <div class="card-header">
              <h4>Total Contact</h4>
            </div>
            <div class="card-body">
              <?= $total_contact ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon bg-success">
            <i class="far fa-newspaper"></i>
          </div>
          <div class="card-wrap">
            <div class="card-header">
              <h4>Total About</h4>
            </div>
            <div class="card-body">
              <?= $total_about ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once '../layout/_bottom.php';
?>