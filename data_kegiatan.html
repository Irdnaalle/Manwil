<?php
include 'koneksi.php';

// Ambil keyword pencarian jika ada
$search = isset($_GET['search']) ? $koneksi->real_escape_string($_GET['search']) : '';

$sql = "SELECT * FROM kegiatan";
if ($search != '') {
  $sql .= " WHERE 
        nama LIKE '%$search%' OR 
        wilayah LIKE '%$search%' OR 
        pekerjaan LIKE '%$search%' OR 
        nomor LIKE '%$search%' OR
        lokasi LIKE '%$search%'";
}
$sql .= " ORDER BY LPAD(nomor, 3, '0') ASC";
$result = $koneksi->query($sql);

// Data pegawai (fix)
$pegawaiList = [
  'Ibu Eva',
  'Ibu Cherry',
  'Bapak Supra',
  'Bapak Soni',
  'Bapak Henky',
  'Bapak Riko',
  'Ibu Bertha',
  'Ibu Lia',
  'Ibu Panda',
  'Bapak Bahdi',
  'Bang Joko'
];

// Data wilayah
$wilayahList = [];
$resWilayah = mysqli_query($koneksi, "SELECT wilayah FROM kegiatan ORDER BY wilayah ASC");
while ($rowW = mysqli_fetch_assoc($resWilayah)) {
  $wilayahList[] = $rowW['wilayah'];
}

// Data pekerjaan
$pekerjaanList = [];
$resPekerjaan = mysqli_query($koneksi, "SELECT pekerjaan FROM kegiatan ORDER BY pekerjaan ASC");
while ($rowP = mysqli_fetch_assoc($resPekerjaan)) {
  $pekerjaanList[] = $rowP['pekerjaan'];
}

// Data lokasi
$lokasiList = [];
$resLokasi = mysqli_query($koneksi, "SELECT lokasi FROM kegiatan GROUP BY lokasi ORDER BY lokasi ASC");
while ($rowL = mysqli_fetch_assoc($resLokasi)) {
  $lokasiList[] = $rowL['lokasi'];
}

// Nomor yang sudah dipakai
$nomorDipakai = [];
$resNomor = mysqli_query($koneksi, "SELECT nomor FROM kegiatan");
while ($rowN = mysqli_fetch_assoc($resNomor)) {
  $nomorDipakai[] = $rowN['nomor'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Kegiatan Pegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .sidebar {
      width: 220px;
      height: 100vh;
      position: fixed;
      background-color: #000;
      color: #fff;
      padding-top: 30px;
    }

    .sidebar h4 {
      text-align: center;
      font-size: 18px;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: #fff;
      text-decoration: none;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #204175;
    }

    .main-content {
      margin-left: 220px;
      padding: 40px;
    }

    h2 {
      color: #1e3a8a;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .table th {
      background-color: #111827;
      color: white;
    }

    .btn i {
      vertical-align: middle;
    }
  </style>
</head>

<body>
  <div class="sidebar">
    <h4>Manajemen Wilayah</h4>
    <a href="index.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>
    <a href="data_kegiatan.php" class="active"><i class="bi bi-table"></i> Data Kegiatan</a>
  </div>
  <div class="main-content">
    <h2>Data Kegiatan Pegawai</h2>
    <form class="row mb-4 align-items-center" method="get">
      <div class="col-md-8">
        <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, wilayah, pekerjaan, atau lokasi..." value="<?= htmlspecialchars($search) ?>">
      </div>
    </form>
    <div class="col-md">
      <a href="input_kegiatan.php" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
      </a>
    </div>

    <div class="table-responsive mt-3">
      <table class="table table-bordered text-center align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Wilayah</th>
            <th>Pekerjaan</th>
            <th>Nomor</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): $no = 1;
            while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['wilayah']) ?></td>
                <td><?= htmlspecialchars($row['pekerjaan']) ?></td>
                <td><?= htmlspecialchars($row['nomor']) ?></td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td><span class="badge bg-<?= getWarnaStatus($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                <td>
                  <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_kegiatan'] ?>">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <a href="hapus_kegiatan.php?id=<?= $row['id_kegiatan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editModal<?= $row['id_kegiatan'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="post" action="">
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Data Kegiatan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['id_kegiatan'] ?>">

                        <div class="mb-3">
                          <label>Nama</label>
                          <select name="nama" class="form-select">
                            <?php foreach ($pegawaiList as $p): ?>
                              <option value="<?= $p ?>" <?= $p == $row['nama'] ? 'selected' : '' ?>><?= $p ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label>Wilayah</label>
                          <select name="wilayah" class="form-select" required>
                            <?php
                            $wilayah_list = [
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

                            foreach ($wilayah_list as $wil) {
                              $selected = ($wil == $row['wilayah']) ? 'selected' : '';
                              echo "<option value=\"$wil\" $selected>$wil</option>";
                            }
                            ?>
                          </select>
                        </div>

                        <div class="mb-3">
                          <label>Pekerjaan</label>
                          <select name="pekerjaan" class="form-select" required>
                            <?php
                            $pekerjaan_list = [
                              "Perbaikan Jalan",
                              "Peningkatan Jalan",
                              "Peningkatan Drainase",
                              "Pembuatan Drainase",
                              "Penyediaan",
                              "Pembangunan Rumah Layak Huni",
                              "Penataan Kawasan Permukiman"
                            ];

                            foreach ($pekerjaan_list as $pek) {
                              $selected = ($pek == $row['pekerjaan']) ? 'selected' : '';
                              echo "<option value=\"$pek\" $selected>$pek</option>";
                            }
                            ?>
                          </select>
                        </div>


                        <div class="mb-3">
                          <label>Nomor</label>
                          <select name="nomor" class="form-select" required>
                            <?php
                            for ($i = 1; $i <= 200; $i++):
                              $numStr = str_pad($i, 3, "0", STR_PAD_LEFT); // format 001, 002, dst

                              // cek apakah nomor ini sudah dipakai
                              $isUsed = in_array($numStr, $nomorDipakai) && $numStr != $row['nomor'];

                              // tambahkan teks "Nomor sudah digunakan" kalau dipakai
                              $label = $isUsed ? "$numStr - Nomor sudah digunakan" : $numStr;

                              // set atribut selected
                              $selected = ($numStr == $row['nomor']) ? 'selected' : '';

                              // set disable jika sudah dipakai dan bukan miliknya
                              $disabled = $isUsed ? 'disabled' : '';

                              echo "<option value='$numStr' $selected $disabled>$label</option>";
                            endfor;
                            ?>
                          </select>
                        </div>

                        <div class="col-md-6">
                          <label class="form-label">Lokasi</label>
                          <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($row['lokasi']) ?>" required>
                        </div>

                        <div class="mb-3">
                          <label>Status</label>
                          <select name="status" class="form-select">
                            <option <?= $row['status'] == 'Belum Dikerjakan' ? 'selected' : '' ?>>Belum Dikerjakan</option>
                            <option <?= $row['status'] == 'Sedang Dikerjakan' ? 'selected' : '' ?>>Sedang Dikerjakan</option>
                            <option <?= $row['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                          </select>


                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            <?php endwhile;
          else: ?>
            <tr>
              <td colspan="8">Tidak ada data ditemukan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
function getWarnaStatus($status)
{
  if ($status === 'Belum Dikerjakan') return 'danger';
  if ($status === 'Sedang Dikerjakan') return 'warning';
  if ($status === 'Selesai') return 'success';
  return 'secondary';
}

// PROSES UPDATE DATA
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $wilayah = $_POST['wilayah'];
  $pekerjaan = $_POST['pekerjaan'];
  $nomor = $_POST['nomor'];
  $lokasi = $_POST['lokasi'];
  $status = $_POST['status'];

  // Cek nomor sudah dipakai atau belum (kecuali milik sendiri)
  $cekNomor = mysqli_query($koneksi, "SELECT id_kegiatan FROM kegiatan WHERE nomor='$nomor' AND id_kegiatan!='$id'");
  if (mysqli_num_rows($cekNomor) > 0) {
    echo "<script>alert('Nomor sudah dipakai, pilih nomor lain.'); location.href='data_kegiatan.php';</script>";
    exit;
  }

  $sql = "UPDATE kegiatan SET 
            nama='$nama', 
            wilayah='$wilayah', 
            pekerjaan='$pekerjaan', 
            nomor='$nomor', 
            lokasi='$lokasi', 
            status='$status' 
          WHERE id_kegiatan=$id";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>location.href='data_kegiatan.php';</script>";
  } else {
    echo "<script>alert('Gagal mengupdate data: " . mysqli_error($koneksi) . "');</script>";
  }
}
?>