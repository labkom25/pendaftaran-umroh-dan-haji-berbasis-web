

<?php
// Panggil koneksi database
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_POST['simpan'])) {
	$nik           		= mysqli_real_escape_string($conn, trim($_POST['nik']));
	$nama          		= mysqli_real_escape_string($conn, trim($_POST['nama']));
	$tempat_lahir  		= mysqli_real_escape_string($conn, trim($_POST['tempat_lahir']));

	$tanggal       		= $_POST['tanggal_lahir'];
	$tgl           		= explode('-', $tanggal);
	$tanggal_lahir 		= $tgl[2] . "-" . $tgl[1] . "-" . $tgl[0];

	$jenis_kelamin 		= $_POST['jenis_kelamin'];
	$paket         		= $_POST['paket'];
	$alamat        		= mysqli_real_escape_string($conn, trim($_POST['alamat']));
	$no_telepon    		= $_POST['no_telepon'];
	$kesehatan     		= $_POST['kesehatan'];
	$klasifikasi   		= $_POST['klasifikasi'];
	$kamar         		= $_POST['kamar'];
	$umrohke   			= $_POST['umrohke'];

	$jadwalb       		= $_POST['jadwal'];
	$jdwl           	= explode('-', $jadwalb);
	$jadwal				= $jdwl[2] . "-" . $jdwl[1] . "-" . $jdwl[0];

	$referensi   		= $_POST['referensi'];
	$dp   				= str_replace(['.', ','], ['', '.'], $_POST['dp']);
	$handling   		= str_replace(['.', ','], ['', '.'], $_POST['handling']);

	$paspor 			= $_POST['paspor'];
	$exp  				= $_POST['exp'];
	$bpjs 				= $_POST['bpjs'];


	// perintah query untuk menyimpan data ke tabel is_siswa
	$query = mysqli_query($conn, "INSERT INTO jamaah (nik,
													 nama,
													 tempat_lahir,
													 tanggal_lahir,
													 jenis_kelamin,
													 paket,
													 alamat,
													 no_telepon,
													 kesehatan,
													 klasifikasi,
													 kamar,
													 umrohke,
													 jadwal,
													 referensi,
													 dp,
													 handling,
													 paspor,
													 exp,
													 bpjs)
											  VALUES('$nik',
													 '$nama',
													 '$tempat_lahir',
													 '$tanggal_lahir',
													 '$jenis_kelamin',
													 '$paket',
													 '$alamat',
													 '$no_telepon',
													 '$kesehatan',
													 '$klasifikasi',
													 '$kamar',
													 '$umrohke',
													 '$jadwal',
													 '$referensi',
													 '$dp',
													 '$handling',
													 '$paspor',
													 '$exp',
													 '$bpjs')");

	// cek hasil query
	if ($query) {
		// jika berhasil tampilkan pesan berhasil insert data
		header('location: index.php?alert=2');
	} else {
		// jika gagal tampilkan pesan kesalahan
		header('location: index.php?alert=1');
	}
}
?>