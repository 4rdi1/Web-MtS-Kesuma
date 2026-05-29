<?php
require_once "config/koneksi.php";
require_once "config/functions.php";

$page_title = "PPDB MTS Kesuma Sumbersari";
$setting = get_ppdb_setting();
$is_open = ppdb_is_open($setting);
$base_path = "";

include "layout/header.php";
?>
<section class="page-hero">
  <h1>Informasi PPDB Online</h1>
  <p>Pendaftaran peserta didik baru MTs Kesuma Sumbersari</p>
</section>

<section class="content-section">
  <div class="container two-col">
    <div class="text-block">
      <h3>Alur Pendaftaran Manual Menjadi Digital</h3>
      <p>Sebelumnya calon siswa mengisi formulir kertas atau Google Form. Melalui portal ini, calon siswa dapat mengisi formulir secara online, mengunggah dokumen, dan memperoleh kartu pendaftaran digital.</p>

      <h3>Data Wajib Calon Siswa</h3>
      <p>Nama lengkap, NISN, asal sekolah, tempat tanggal lahir, anak ke, alamat siswa, nama ayah, nama ibu, pekerjaan ayah, pekerjaan ibu, dan nomor WhatsApp.</p>

      <h3>Dokumen Wajib</h3>
      <p>Kartu Keluarga dan Akta Kelahiran.</p>
    </div>

    <div class="panel">
      <h2>Ketentuan PPDB <?= e($setting['tahun_ajaran']); ?></h2>

      <div class="info-row"><span>Kuota</span><b>: Tidak ada batasan kuota</b></div>
      <div class="info-row"><span>Kriteria Seleksi</span><b>: Tidak ada seleksi</b></div>
      <div class="info-row"><span>Pengumuman</span><b>: Otomatis diterima</b></div>
      <div class="info-row"><span>PPDB Dibuka</span><b>: <?= e(tanggal_indonesia($setting['tanggal_buka'])); ?></b></div>
      <div class="info-row"><span>PPDB Ditutup</span><b>: <?= e(tanggal_indonesia($setting['tanggal_tutup'])); ?></b></div>
      <div class="info-row"><span>Status Saat Ini</span><b>: <?= $is_open ? "Pendaftaran Dibuka" : "Pendaftaran Ditutup"; ?></b></div>
      <div class="info-row"><span>Kartu Digital</span><b>: Tersedia setelah daftar</b></div>
      <div class="info-row"><span>Laporan Admin</span><b>: Cetak dan ekspor Excel, Word, PDF</b></div>

      <?php if(!empty($setting['informasi'])): ?>
        <div class="alert" style="margin-top:15px;"><?= e($setting['informasi']); ?></div>
      <?php endif; ?>

      <br>
      <?php if($is_open): ?>
        <a href="daftar.php" class="btn light">Daftar Sekarang</a>
      <?php else: ?>
        <div class="alert error">Pendaftaran PPDB sedang ditutup. Silakan cek kembali sesuai jadwal yang telah ditentukan.</div>
      <?php endif; ?>
    </div>
  </div>

  <div class="container flow">
    <h2>Alur Pendaftaran PPDB</h2>
    <div class="flow-steps">
      <div class="step"><strong>1</strong><span>Isi<br>Formulir</span></div><span class="arrow">→</span>
      <div class="step"><strong>2</strong><span>Upload KK<br>& Akta</span></div><span class="arrow">→</span>
      <div class="step"><strong>3</strong><span>Data<br>Tersimpan</span></div><span class="arrow">→</span>
      <div class="step"><strong>4</strong><span>Status<br>Diterima</span></div><span class="arrow">→</span>
      <div class="step"><strong>5</strong><span>Cetak<br>Kartu</span></div>
    </div>
  </div>
</section>

<?php include "layout/footer.php"; ?>
