<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']); // pastikan id integer

  // Cek apakah data ada
  $cek = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id_kegiatan = $id");
  if (mysqli_num_rows($cek) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data_kegiatan.php';</script>";
    exit;
  }

  // Hapus data
  $hapus = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id_kegiatan = $id");

  if ($hapus) {
    echo "<script>window.location='data_kegiatan.php';</script>";
  } else {
    echo "<script>alert('Gagal menghapus data!'); window.location='data_kegiatan.php';</script>";
  }
} else {
  echo "<script>alert('ID tidak ditemukan!'); window.location='data_kegiatan.php';</script>";
}
