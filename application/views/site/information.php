<?php
$title='Informasi | '.($settings['site_name']??'Sukamulya');
$citizen_shell=TRUE; $shell_active='info'; // header merah (warga & tamu)
$this->load->view('site/header',compact('title','settings','menu','citizen_shell','shell_active'));
$rt_label=trim((string)($settings['brand_label']??'RT 009/008'));
$rt_area=trim((string)($settings['brand_subtitle']??'Suka Mulya IV'));
?>
<link rel="stylesheet" href="<?= base_url('assets/information-v3.css') ?>?v=<?= filemtime(FCPATH.'assets/information-v3.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-red.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-red.css') ?>">
<?php
$directory=array(
  array('keuangan','info-card-kas.webp','cash','Laporan Kas RT','Pemasukan, pengeluaran, dan bukti transaksi kas RT.'),
  array('warga/iuran','info-card-iuran.webp','dues','Iuran Warga','Masuk untuk melihat status iuran dan riwayat pembayaran Anda.'),
  array('agenda','info-card-agenda.webp','agenda','Agenda Kegiatan','Jadwal kegiatan dan acara lingkungan RT.'),
  $pages
    ? array('halaman/'.$pages[0]['slug'],'info-card-profil.webp','profile',$pages[0]['title'],'Informasi lengkap struktur, wilayah, dan data warga.')
    : array('profil','info-card-profil.webp','profile','Profil Lingkungan','Informasi lengkap struktur, wilayah, dan data warga.'),
);
?>
<link rel="stylesheet" href="<?= base_url('assets/mobile-warm.css') ?>?v=<?= filemtime(FCPATH.'assets/mobile-warm.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/information-mobile.css') ?>?v=<?= filemtime(FCPATH.'assets/information-mobile.css') ?>">
<?php
// Versi HP (mockup 18 Des 2026): blok .infm; header, logo & tombol Kembali memakai bawaan. Desktop tetap .inf-hero + .inf-cards.
if(!isset($this->feature_gate))$this->load->library('Feature_gate');
$infm_img=function($f){return base_url('assets/img/info/'.$f).'?v='.filemtime(FCPATH.'assets/img/info/'.$f);};
$infm_svg=function($d){return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';};
$infm_tiles=array();
if($this->feature_gate->link_ok('pengumuman','warga'))$infm_tiles[]=array('pengumuman','Pengumuman','<path d="M3 10.5v3l2.5.5L15 19V5L5.5 9.5zM15 9a3.5 3.5 0 0 1 0 6M6.5 14.5l1.5 5h3l-1.2-4.2M18.5 7.5l2-1.5M19 12h2.5M18.5 16.5l2 1.5"/>');
if($this->feature_gate->link_ok('agenda','warga'))$infm_tiles[]=array('agenda','Agenda Kegiatan','<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/><path d="M8 13.5h.01M12 13.5h.01M16 13.5h.01M8 17h.01M12 17h.01M16 17h.01" stroke-width="2.6"/>');
$infm_tiles[]=array('warga/layanan','Layanan Warga','<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h5M14 3l5 5v3M14 3v5h5M8.5 12h6M8.5 16h3"/><path d="M20.5 13.5l-5.5 5.5-2.5.5.5-2.5 5.5-5.5a1.4 1.4 0 0 1 2 2z"/>');
$infm_tiles[]=array('warga/iuran','Iuran Warga','<ellipse cx="12" cy="6" rx="7.5" ry="3"/><path d="M4.5 6v12c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3V6M4.5 12c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3"/>');
?>
<main class="inf-page crd-page crd-info mw-page">
  <header class="mw-header mw-only"><?php $this->load->view('site/mobile_brand_header',array('settings'=>$settings)); ?></header>
  <section class="infm mw-only" aria-labelledby="infm-h1">
    <div class="infm-top"><a class="anx-back app-back infm-back" href="<?= site_url($this->session->userdata('citizen_id')?'warga':'') ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>Kembali</a></div>
    <div class="infm-rt"><img class="infm-leaf is-l" src="<?= $infm_img('mw-inf-leafl.webp') ?>" alt=""><img class="infm-leaf is-r" src="<?= $infm_img('mw-inf-leafr.webp') ?>" alt=""><strong><?= html_escape($rt_label) ?></strong><span><?= html_escape(trim((string)($settings['letter_environment']??''))?:$rt_area) ?></span></div>
    <img class="infm-scene" src="<?= $infm_img('mw-inf-scene.webp') ?>" alt="">
    <h1 id="infm-h1">Informasi <b>Warga</b></h1>
    <i class="infm-rule" aria-hidden="true"></i>
    <nav class="infm-grid" aria-label="Pilihan informasi">
      <?php foreach($infm_tiles as $t): ?><a class="infm-tile" href="<?= site_url($t[0]) ?>"><span class="infm-ic"><?= $infm_svg($t[2]) ?></span><strong><?= html_escape($t[1]) ?></strong></a><?php endforeach; ?>
    </nav>
  </section>
  <section class="inf-hero">
    <img class="inf-leaf" src="<?= base_url('assets/mockup/info-hero-leaf.webp') ?>" alt="">
    <img class="inf-art" src="<?= base_url(html_escape($settings['information_page_image']??'assets/mockup/info-hero-art.webp')) ?>" alt="Warga <?= html_escape($rt_label.' '.$rt_area) ?> menyapa di depan gerbang lingkungan">
    <div class="inf-copy">
      <a class="anx-back app-back mw-only" href="<?= site_url($this->session->userdata('citizen_id')?'warga':'') ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>Kembali</a>
      <span>INFORMASI LINGKUNGAN</span>
      <h1>Informasi <b>Warga</b></h1>
      <i class="inf-rule" aria-hidden="true"></i>
      <p>Temukan berbagai informasi penting seputar lingkungan, layanan warga, keuangan RT, agenda kegiatan, dan profil wilayah dalam satu tempat yang mudah diakses.</p>
    </div>
  </section>
  <section class="inf-cards" aria-label="Pilihan informasi">
    <?php foreach($directory as $item): ?>
    <a class="inf-card <?= $item[2] ?>" href="<?= site_url($item[0]) ?>">
      <img src="<?= base_url('assets/mockup/'.$item[1]) ?>" alt="">
      <strong><?= html_escape($item[3]) ?></strong>
      <small><?= html_escape($item[4]) ?></small>
      <span class="inf-arrow" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16M13 5l7 7-7 7"></path></svg></span>
    </a>
    <?php endforeach; ?>
  </section>
  <?php $this->load->view('citizen/red_deco'); ?>
</main>
<?php $this->load->view('site/footer',array('settings'=>$settings,'citizen_shell'=>FALSE)); ?>
