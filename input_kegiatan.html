<?php
include 'koneksi.php';

// Proses simpan data jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama'];
  $wilayah = $_POST['wilayah'];
  $pekerjaan = $_POST['pekerjaan'];
  $nomor = $_POST['nomor'];
  $lokasi = $_POST['lokasi'];
  $status = $_POST['status'];

  // Cek apakah nomor sudah dipakai
  $cek = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE nomor='$nomor'");
  if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Nomor sudah digunakan! Silakan pilih nomor lain.'); window.location='input_kegiatan.php';</script>";
    exit;
  }

  // Simpan ke database
  $simpan = mysqli_query($koneksi, "INSERT INTO kegiatan (nama, wilayah, pekerjaan, nomor, lokasi, status) 
              VALUES ('$nama', '$wilayah', '$pekerjaan', '$nomor', '$lokasi', '$status')");

  if ($simpan) {
    echo "<script>alert('Data berhasil disimpan!'); window.location='input_kegiatan.php';</script>";
  } else {
    echo "<script>alert('Gagal menyimpan data!');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Input Kegiatan Pegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 0;
    }

    .main-content {
      padding: 40px;
      max-width: 800px;
      margin: auto;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }

    .form-control,
    .form-select {
      border-radius: 10px;
    }

    .btn-primary {
      background-color: #204175;
      border: none;
      border-radius: 10px;
      padding: 10px 25px;
    }

    .btn-primary:hover {
      background-color: #2563eb;
    }

    .btn i {
      vertical-align: middle;
    }

    option:disabled {
      color: gray;
    }
  </style>
</head>

<body>
  <div class="main-content">
    <div class="card">
      <h2 class="mb-4 text-center text-primary">Input Kegiatan Pegawai</h2>
      <form method="POST">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Nama Pegawai</label>
            <select name="nama" class="form-select" required>
              <option value="">-- Pilih Nama Pegawai --</option>
              <?php
              $pegawai = ['Ibu Eva', 'Ibu Cherry', 'Bapak Supra', 'Bapak Soni', 'Bapak Henky', 'Bapak Riko', 'Ibu Bertha', 'Ibu Lia', 'Ibu Panda', 'Bapak Bahdi', 'Bang Joko'];
              foreach ($pegawai as $p) {
                echo "<option value='$p'>$p</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Wilayah</label>
            <select name="wilayah" class="form-select" required>
              <option value="">-- Pilih Wilayah --</option>
              <?php
              $wilayah = [
                "Kota Palangka Raya",
                "Kabupaten Barito Selatan",
                "Kabupaten Barito Timur",
                "Kabupaten Barito Utara",
                "Kabupaten Gunung Mas",
                "Kabupaten Kapuas",
                "Kabupaten Katingan",
                "Kabupaten Kotawaringin Barat",
                "Kabupaten Kotawaringin Timur",
                "Kabupaten Lamandau",
                "Kabupaten Murung Raya",
                "Kabupaten Pulang Pisau",
                "Kabupaten Seruyan",
                "Kabupaten Sukamara"
              ];
              foreach ($wilayah as $w) {
                echo "<option value='$w'>$w</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Pekerjaan</label>
            <select name="pekerjaan" class="form-select" required>
              <option value="">-- Pilih Pekerjaan --</option>
              <?php
              $pekerjaan = [
                "Perbaikan Jalan",
                "Peningkatan Jalan",
                "Peningkatan Drainase",
                "Pembuatan Drainase",
                "Penyediaan",
                "Pembangunan Rumah Layak Huni",
                "Penataan Kawasan Permukiman"
              ];
              foreach ($pekerjaan as $p) {
                echo "<option value='$p'>$p</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Nomor</label>
            <select name="nomor" class="form-select" required>
              <option value="">-- Pilih Nomor --</option>
              <?php
              for ($i = 1; $i <= 200; $i++) {
                $nomor = str_pad($i, 3, '0', STR_PAD_LEFT);
                $cek = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE nomor='$nomor'");
                if (mysqli_num_rows($cek) > 0) {
                  echo "<option value='$nomor' disabled>$nomor (Sudah dipakai)</option>";
                } else {
                  echo "<option value='$nomor'>$nomor</option>";
                }
              }
              ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="">-- Pilih Status --</option>
              <option value="Belum Dikerjakan">Belum Dikerjakan</option>
              <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>

          <div class="col-12 text-end mt-4">
            <a href="data_kegiatan.php" class="btn btn-danger me-2">
              <i class="bi bi-backspace-fill"></i> Kembali
            </a>
            <button class="btn btn-primary" type="submit">
              <i class="bi bi-save me-1"></i> Simpan
            </button>
          </div>

        </div>
      </form>
    </div>
  </div>
</body>

</html>