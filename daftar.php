<?php
require_once "config/koneksi.php";
require_once "config/functions.php";

mysqli_report(MYSQLI_REPORT_OFF);

if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

function ppdb_upload_file_safe($field_name) {
    if (!isset($_FILES[$field_name]) || $_FILES[$field_name]['error'] === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if ($_FILES[$field_name]['error'] !== UPLOAD_ERR_OK) {
        return "";
    }

    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    $name = $_FILES[$field_name]['name'];
    $tmp = $_FILES[$field_name]['tmp_name'];
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return "";
    }

    $upload_dir = __DIR__ . "/uploads/dokumen/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $new_name = $field_name . "_" . date("YmdHis") . "_" . rand(1000, 9999) . "." . $ext;
    $target = $upload_dir . $new_name;

    if (move_uploaded_file($tmp, $target)) {
        return $new_name;
    }

    return "";
}

function ppdb_generate_no_safe($conn) {
    $tahun = date('Y');
    $prefix = "PPDB-$tahun-";

    $q = mysqli_query($conn, "SELECT no_pendaftaran FROM pendaftar WHERE no_pendaftaran LIKE '$prefix%' ORDER BY no_pendaftaran DESC LIMIT 1");
    $last_number = 0;

    if ($q && mysqli_num_rows($q) > 0) {
        $row = mysqli_fetch_assoc($q);
        $last_number = (int) substr($row['no_pendaftaran'], -4);
    }

    return $last_number + 1;
}

$error = "";
$setting = function_exists('get_ppdb_setting') ? get_ppdb_setting() : [
    'tahun_ajaran' => '2026/2027',
    'tanggal_buka' => '2026-04-01',
    'tanggal_tutup' => '2026-07-31',
    'status_pendaftaran' => 'Aktif',
    'informasi' => ''
];

$is_open = function_exists('ppdb_is_open') ? ppdb_is_open($setting) : true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_open) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap'] ?? '');
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn'] ?? '');
    $asal_sekolah = mysqli_real_escape_string($conn, $_POST['asal_sekolah'] ?? '');
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir'] ?? '');
    $anak_ke = mysqli_real_escape_string($conn, $_POST['anak_ke'] ?? '');
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $nama_ayah = mysqli_real_escape_string($conn, $_POST['nama_ayah'] ?? '');
    $nama_ibu = mysqli_real_escape_string($conn, $_POST['nama_ibu'] ?? '');
    $pekerjaan_ayah = mysqli_real_escape_string($conn, $_POST['pekerjaan_ayah'] ?? '');
    $pekerjaan_ibu = mysqli_real_escape_string($conn, $_POST['pekerjaan_ibu'] ?? '');
    $no_whatsapp = mysqli_real_escape_string($conn, $_POST['no_whatsapp'] ?? '');

    $file_kk = ppdb_upload_file_safe('file_kk');
    $file_akta = ppdb_upload_file_safe('file_akta');

    if ($nama_lengkap && $nisn && $asal_sekolah && $no_whatsapp) {
        $tahun = date('Y');
        $prefix = "PPDB-$tahun-";
        $start_number = ppdb_generate_no_safe($conn);
        $saved = false;
        $last_error = "";

        for ($i = 0; $i < 50; $i++) {
            $nomor = $start_number + $i;
            $no_pendaftaran = $prefix . str_pad($nomor, 4, "0", STR_PAD_LEFT);

            $sql = "INSERT INTO pendaftar 
            (no_pendaftaran,nama_lengkap,nisn,asal_sekolah,tempat_lahir,tanggal_lahir,anak_ke,alamat,nama_ayah,nama_ibu,pekerjaan_ayah,pekerjaan_ibu,no_whatsapp,file_kk,file_akta,tanggal_daftar,status)
            VALUES
            ('$no_pendaftaran','$nama_lengkap','$nisn','$asal_sekolah','$tempat_lahir','$tanggal_lahir','$anak_ke','$alamat','$nama_ayah','$nama_ibu','$pekerjaan_ayah','$pekerjaan_ibu','$no_whatsapp','$file_kk','$file_akta',CURDATE(),'Diterima')";

            if (mysqli_query($conn, $sql)) {
                $saved = true;
                header("Location: kartu-pendaftaran.php?no=" . urlencode($no_pendaftaran));
                exit;
            }

            $last_error = mysqli_error($conn);

            if (stripos($last_error, "Duplicate entry") === false) {
                break;
            }
        }

        if (!$saved) {
            $error = "Gagal menyimpan data. Silakan coba lagi. Detail: " . $last_error;
        }
    } else {
        $error = "Nama lengkap, NISN, asal sekolah, dan nomor WhatsApp wajib diisi.";
    }
}

$page_title = "Form Pendaftaran PPDB";
$base_path = "";
include "layout/header.php";
?>
<section class="page-hero">
  <h1>Form Pendaftaran PPDB</h1>
  <p>Silakan isi data calon peserta didik baru MTs Kesuma Sumbersari</p>
</section>

<section class="content-section">
  <div class="container">
    <form class="form-card" method="POST" enctype="multipart/form-data" style="max-width:900px;margin:auto;border-radius:18px;">
      <h2>Data Calon Siswa</h2>

      <?php if (!$is_open): ?>
        <div class="alert error">
          Pendaftaran PPDB sedang ditutup.
          <?php if(function_exists('tanggal_indonesia')): ?>
            <br>Jadwal pendaftaran: <?= e(tanggal_indonesia($setting['tanggal_buka'])); ?> sampai <?= e(tanggal_indonesia($setting['tanggal_tutup'])); ?>.
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert error"><?= e($error); ?></div>
      <?php endif; ?>

      <div class="grid-form">
        <div class="form-row">
          <label>Nama Lengkap</label>
          <input type="text" name="nama_lengkap" required>
        </div>

        <div class="form-row">
          <label>NISN</label>
          <input type="text" name="nisn" required>
        </div>

        <div class="form-row">
          <label>Asal Sekolah</label>
          <input type="text" name="asal_sekolah" required>
        </div>

        <div class="form-row">
          <label>Tempat Lahir</label>
          <input type="text" name="tempat_lahir">
        </div>

        <div class="form-row">
          <label>Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir">
        </div>

        <div class="form-row">
          <label>Anak Ke</label>
          <input type="number" name="anak_ke" min="1">
        </div>

        <div class="form-row full">
          <label>Alamat Siswa</label>
          <textarea name="alamat"></textarea>
        </div>

        <div class="form-row">
          <label>Nama Ayah</label>
          <input type="text" name="nama_ayah">
        </div>

        <div class="form-row">
          <label>Nama Ibu</label>
          <input type="text" name="nama_ibu">
        </div>

        <div class="form-row">
          <label>Pekerjaan Ayah</label>
          <input type="text" name="pekerjaan_ayah">
        </div>

        <div class="form-row">
          <label>Pekerjaan Ibu</label>
          <input type="text" name="pekerjaan_ibu">
        </div>

        <div class="form-row">
          <label>Nomor WhatsApp</label>
          <input type="text" name="no_whatsapp" required>
        </div>

        <div class="form-row">
          <label>Upload Kartu Keluarga</label>
          <input type="file" name="file_kk" accept=".pdf,.jpg,.jpeg,.png">
        </div>

        <div class="form-row">
          <label>Upload Akta Kelahiran</label>
          <input type="file" name="file_akta" accept=".pdf,.jpg,.jpeg,.png">
        </div>
      </div>

      <br>
      <button type="submit" class="btn" <?= !$is_open ? "disabled style='opacity:.5;cursor:not-allowed;'" : ""; ?>>Simpan Pendaftaran</button>
    </form>
  </div>
</section>

<?php include "layout/footer.php"; ?>
