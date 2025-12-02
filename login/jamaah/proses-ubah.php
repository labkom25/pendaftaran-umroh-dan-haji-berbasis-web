<?php
require_once '../../Asset/koneksi/koneksi.php';

if (isset($_POST['simpan'])) {
	if (isset($_POST['nik'])) {
		$nik            = mysqli_real_escape_string($conn, trim($_POST['nik']));
		$nama           = mysqli_real_escape_string($conn, trim($_POST['nama']));
		$tempat_lahir   = mysqli_real_escape_string($conn, trim($_POST['tempat_lahir']));

		$tanggal        = $_POST['tanggal_lahir'];
		$tgl            = explode('-', $tanggal);
		$tanggal_lahir  = $tgl[2] . "-" . $tgl[1] . "-" . $tgl[0];

		$jenis_kelamin  = $_POST['jenis_kelamin'];
		$paket          = $_POST['paket'];
		$alamat         = mysqli_real_escape_string($conn, trim($_POST['alamat']));
		$no_telepon     = $_POST['no_telepon'];
		$kesehatan      = $_POST['kesehatan'];
		$klasifikasi    = $_POST['klasifikasi'];
		$kamar          = $_POST['kamar'];
		$umrohke		= $_POST['umrohke'];

		$jadwalb       	= $_POST['jadwal'];
		$jdwl           = explode('-', $jadwalb);
		$jadwal			= $jdwl[2] . "-" . $jdwl[1] . "-" . $jdwl[0];

		$referensi   	= $_POST['referensi'];
		$dp   			= str_replace(['.', ','], ['', '.'], $_POST['dp']);
		$handling   	= str_replace(['.', ','], ['', '.'], $_POST['handling']);

		$paspor			= $_POST['paspor'];
		$exp			= $_POST['exp'];
		$bpjs			= $_POST['bpjs'];

		// perintah query untuk mengubah data pada tabel is_siswa
		$query = mysqli_query($conn, "UPDATE jamaah SET 	nama 			= '$nama',
														tempat_lahir 	= '$tempat_lahir',
														tanggal_lahir 	= '$tanggal_lahir',
														jenis_kelamin 	= '$jenis_kelamin',
														paket 			= '$paket',
														alamat 			= '$alamat',
														no_telepon 		= '$no_telepon',
														kesehatan 		= '$kesehatan',
														klasifikasi 	= '$klasifikasi',
														kamar	 		= '$kamar',
														umrohke	 		= '$umrohke',
														jadwal	 		= '$jadwal',
														referensi	 	= '$referensi',
														dp	 			= '$dp',
														handling	 	= '$handling',
														paspor	 		= '$paspor',
														exp	 			= '$exp',
														bpjs	 		= '$bpjs'
														
												  WHERE nik 			= '$nik'");

		// cek query
		if ($query) {
			// jika berhasil tampilkan pesan berhasil update data
			header('location: index.php?alert=3');
		} else {
			// jika gagal tampilkan pesan kesalahan
			header('location: index.php?alert=1');
		}
	}
}
