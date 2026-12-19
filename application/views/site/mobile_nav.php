<?php
$this->load->helper('official_icons');
$mb_logged=(bool)$this->session->userdata('citizen_id');
$mb_uri=uri_string();
$mb_is=function($pattern)use($mb_uri){return (bool)preg_match('#^('.$pattern.')(/|$)#',$mb_uri);};
// 19 Des 2026: pengunjung (belum login) hanya melihat menu publik. Menu warga (Pengajuan, Iuran, dll.) baru tampil setelah login.
$mb_main=array(
 array('','home','Beranda',$mb_uri===''),
 array('profil','person','Profil',$mb_is('profil|struktur')),
 array('pengumuman','megaphone','Pengumuman',$mb_is('pengumuman')),
 array('galeri','image','Galeri',$mb_is('galeri')),
);
$mb_more=array(
 array('agenda','calendar','Agenda Kegiatan','green'),
 // 19 Des 2026: halaman Informasi tidak ditampilkan di HP (permintaan pengguna).
 array('keuangan','chart','Laporan Kas RT','purple'),
);
if($mb_logged){
 array_splice($mb_more,2,0,array(array('warga/iuran','wallet','Iuran Saya','blue'),array('warga/riwayat','clock','Riwayat Pengajuan','green')));
 $mb_more[]=array('warga/password','shield','Ubah Password','purple');
}
$mb_more[]=array('kontak','phone','Kontak RT','red');
if($mb_logged){
 // Warga login (versi HP): hanya 4 menu utama — Kartu Keluarga, Pengajuan Surat, Iuran Warga, Pengaduan & Aspirasi
 // (permintaan 14 Nov 2026). Menu lain tetap dapat dibuka di desktop / lewat URL, hanya tidak ditampilkan di HP.
 $mb_main=array(
  array('warga','home','Beranda',$mb_uri==='warga'),
  array('warga/layanan','doc','Surat',$mb_is('warga/layanan|warga/riwayat|warga/ajukan|warga/draft|warga/pengajuan')),
  array('warga/iuran','wallet','Iuran',$mb_is('warga/iuran')),
 );
 $mb_more=array(
  array('warga/keluarga','people','Kartu Keluarga','orange'),
  array('warga/layanan','doc','Pengajuan Surat','blue'),
  array('warga/iuran','wallet','Iuran Warga','green'),
  array('warga/pengaduan','alert','Pengaduan & Aspirasi','purple'),
  array('warga/ronda','shield','Jadwal Ronda','orange'),
 );
}
// Profil, Pengumuman, dan form Pengajuan Surat (mockup 19 Des 2026) memakai navigasi lima tombol seperti referensi halaman mobile.
$mb_form=$mb_is('warga/ajukan|warga/draft');
if((in_array($mb_uri,array('profil','pengumuman'),TRUE)||$mb_form)&&$mb_logged){
 $mb_main=array(
  array('warga','home','Beranda',FALSE),
  array('profil','person','Profil',$mb_uri==='profil'),
  array('warga/layanan','doc','Pengajuan',$mb_form),
  array('galeri','image','Galeri',FALSE),
 );
}
if(!isset($this->feature_gate))$this->load->library('Feature_gate');
$mb_ok=function($i){return $this->feature_gate->link_ok(strtok($i[0],'#'),'warga');};$mb_main=array_values(array_filter($mb_main,$mb_ok));$mb_more=array_values(array_filter($mb_more,$mb_ok));
$mb_other_active=$mb_logged?($mb_uri==='pengumuman'||$mb_is('warga/keluarga|warga/mutasi|warga/pengaduan|warga/ronda')):$mb_is('agenda|informasi|keuangan|kontak|cari|halaman');
?>
<nav class="mbx-nav<?= $mb_logged&&count($mb_main)===3?' mbx-nav--citizen':'' ?>" aria-label="Navigasi utama">
 <?php foreach($mb_main as $item): ?><a class="<?= $item[3]?'active':'' ?>" href="<?= site_url($item[0]) ?>"<?= $item[3]?' aria-current="page"':'' ?>><?= official_svg($item[1]) ?><span><?= $item[2] ?></span></a><?php endforeach; ?>
 <button type="button" id="mbx-more-open" class="<?= $mb_other_active?'active':'' ?>" aria-haspopup="dialog"><svg class="off-svg" viewBox="0 0 24 24" aria-hidden="true" style="fill:none;stroke:currentColor;stroke-width:1.9"><circle cx="7.2" cy="7.2" r="3.6"/><circle cx="16.8" cy="7.2" r="3.6"/><circle cx="7.2" cy="16.8" r="3.6"/><circle cx="16.8" cy="16.8" r="3.6"/></svg><span>Lainnya</span></button>
</nav>
<dialog class="mbx-sheet" id="mbx-sheet" aria-labelledby="mbx-sheet-title">
 <header><h2 id="mbx-sheet-title">Menu Lainnya</h2><button type="button" id="mbx-more-close" aria-label="Tutup menu"><?= official_svg('close') ?></button></header>
 <div class="mbx-sheet-grid"><?php foreach($mb_more as $item): ?><a class="tint-<?= $item[3] ?>" href="<?= site_url($item[0]) ?>"><span><?= official_svg($item[1]) ?></span><?= $item[2] ?></a><?php endforeach; ?></div>
 <?php if($mb_logged): ?><a class="mbx-sheet-exit" href="<?= logout_url('warga/logout') ?>"><?= official_svg('back') ?>Keluar dari akun</a><?php else: ?><a class="mbx-sheet-login" href="<?= site_url('warga/login') ?>"><?= official_svg('person') ?>Masuk Warga</a><?php endif; ?>
</dialog>
<script src="<?= base_url('assets/mobile-app.js') ?>?v=<?= filemtime(FCPATH.'assets/mobile-app.js') ?>"></script>
