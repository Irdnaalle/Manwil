<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id       = $_POST['id'];
  $nama     = $_POST['nama'];
  $wilayah  = $_POST['wilayah'];
  $pekerjaan = $_POST['pekerjaan'];
  $nomor    = $_POST['nomor'];
  $lokasi   = $_POST['lokasi'];
  $status   = $_POST['status'];

  // Cek apakah nomor sudah dipakai pegawai lain
  $cekNomor = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE nomor='$nomor' AND id_kegiatan != '$id'");
  if (mysqli_num_rows($cekNomor) > 0) {
    echo "<script>alert('Nomor sudah dipakai, silakan pilih nomor lain.');history.back();</script>";
    exit;
  }

  // Update data
  $update = mysqli_query($koneksi, "UPDATE kegiatan SET 
        nama='$nama',
        wilayah='$wilayah',
        pekerjaan='$pekerjaan',
        nomor='$nomor',
        lokasi='$lokasi',
        status='$status'
        WHERE id_kegiatan='$id'
    ");

  if ($update) {
    header("Location: data_kegiatan.php");
  } else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
  }
}
