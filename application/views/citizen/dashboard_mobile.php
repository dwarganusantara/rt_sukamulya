<?php
/* Beranda warga HP (<=767px) — dibuat persis mengikuti mockup 19 Des 2026
   (E:\compare\tampilan-mobile-lengkap-2026-12-19\mockup-beranda-warga). Ikon & ilustrasi dipotong dari mockup: assets/mockup/dwr/.
   Gaya: assets/dashboard-warga-mockup.css. Desktop memakai citizen/dashboard.php seperti biasa. */
$dm_ok=function($route){return $this->feature_gate->link_ok($route,'warga');};
$dm_all=$this->Dashboard_menu_model->all();
$dm_summary=$mobile_summary??array();
$dm_notice=(int)($notify['total']??0);
$dm_avatar=$profile_photo??'assets/mockup/citizen-avatar-female.webp';
$dm_name=ucwords(strtolower(trim((string)$name)));
$dm_img=function($f){$p='assets/mockup/dwr/'.$f;return base_url($p).'?v='.(is_file(FCPATH.$p)?filemtime(FCPATH.$p):0);};
$dm_num=function($k)use($dm_summary){return isset($dm_summary[$k])&&$dm_summary[$k]!==NULL?number_format((int)$dm_summary[$k],0,',','.'):'—';};
// [route, gambar ikon, label]
$dm_menu=array(
 array('pengumuman','ic-pengumuman.webp','Pengumuman'),
 array('agenda','ic-agenda.webp','Agenda'),
 array('warga/layanan','ic-layanan.webp','Layanan Warga'),
 array('warga/iuran','ic-iuran.webp','Iuran Warga'),
 array('warga/keluarga','ic-datawarga.webp','Data Warga'),
 array('keuangan','ic-kas.webp','Kas RT'),
 array('warga/pengaduan','ic-laporan.webp','Laporan'),
 array('struktur','ic-struktur.webp','Struktur Organisasi'),
);
// Isi sheet "Lainnya" (19 Des 2026): 10 menu penting saja, muat satu layar.
// Surat & Iuran sudah di menu bawah; chat memakai tombol melayang; Mutasi Data dibuka dari halaman Kartu Keluarga;
// Jadwal Ronda disembunyikan di HP (halaman tetap ada).
$dm_more_keys=array('profile','family','history','cash','announcements','events','gallery','program','complaints','contacts');
$dm_months=array(1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des');
$dm_date=function($value)use($dm_months){$t=$value?strtotime($value):FALSE;return $t?array(date('d',$t),$dm_months[(int)date('n',$t)]):array('—','');};
$dm_svg=array(
 'home'=>'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2 2.6 11a1 1 0 0 0 .6 1.8H5v7.2c0 .6.4 1 1 1h4v-5.5h4V21h4c.6 0 1-.4 1-1v-7.2h1.8a1 1 0 0 0 .6-1.8z" fill="currentColor"/></svg>',
 'doc'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.8H7.2A2.2 2.2 0 0 0 5 5v14a2.2 2.2 0 0 0 2.2 2.2h9.6A2.2 2.2 0 0 0 19 19V7.8z"/><path d="M14 2.8v5h5M8.8 12.6h6.4M8.8 16.4h6.4"/></svg>',
 'wallet'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 7V5.2a1.6 1.6 0 0 0-2-1.5L5 6.6A2.4 2.4 0 0 0 3.2 9v9.4A2.4 2.4 0 0 0 5.6 20.8h13a2.2 2.2 0 0 0 2.2-2.2V9.2A2.2 2.2 0 0 0 18.6 7H5.4"/><path d="M20.8 11.6h-3.6a1.9 1.9 0 0 0 0 3.8h3.6z"/></svg>',
 'grid'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="7.2" cy="7.2" r="3.6"/><circle cx="16.8" cy="7.2" r="3.6"/><circle cx="7.2" cy="16.8" r="3.6"/><circle cx="16.8" cy="16.8" r="3.6"/></svg>',
 'plus'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>',
 'bell'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 16.6V11a6 6 0 0 1 12 0v5.6l1.6 1.9H4.4z"/><path d="M10 20.6a2.2 2.2 0 0 0 4 0"/></svg>',
 'people'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><circle cx="12" cy="7.6" r="3.4"/><circle cx="5.4" cy="9" r="2.5"/><circle cx="18.6" cy="9" r="2.5"/><path d="M5.8 19.6c0-3.6 2.8-6.2 6.2-6.2s6.2 2.6 6.2 6.2zM1 19.6c0-2.9 1.9-4.8 4.4-4.8 1 0 1.8.2 2.5.7a7.6 7.6 0 0 0-2.6 4.1zM23 19.6c0-2.9-1.9-4.8-4.4-4.8-1 0-1.8.2-2.5.7a7.6 7.6 0 0 1 2.6 4.1z"/></svg>',
 'send'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M21.4 2.6 2.9 10a.8.8 0 0 0 0 1.5l7 2.6 2.6 7a.8.8 0 0 0 1.5 0z"/></svg>',
 'arrow'=>'<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M13 6l6 6-6 6"/></svg>',
);
$dm_feed=function($kind,$item)use($dm_date){
 if(!$item)return '<p class="dwr-empty">'.($kind==='pengumuman'?'Belum ada pengumuman terbaru.':'Belum ada agenda mendatang.').'</p>';
 $d=$dm_date($kind==='pengumuman'?($item['created_at']??''):($item['event_date']??''));
 return '<a class="dwr-feed-item" href="'.site_url($kind.'/'.(int)$item['id']).'"><time><b>'.$d[0].'</b><span>'.$d[1].'</span></time><strong>'.html_escape($item['title']).'</strong></a>';
};
?>
<div class="dm-dashboard dwr">
 <header class="dwr-hero">
  <img class="dwr-hero-art" src="<?= $dm_img('hero.webp') ?>" alt="" aria-hidden="true" width="586" height="405" fetchpriority="high" decoding="async">
  <img class="dwr-leaves" src="<?= $dm_img('leaves-tl.webp') ?>" alt="" aria-hidden="true"><img class="dwr-leaves-bl" src="<?= $dm_img('leaves-bl.webp') ?>" alt="" aria-hidden="true">
  <a class="dwr-brand" href="<?= site_url('warga') ?>"><img src="<?= base_url('assets/mockup/logo.webp') ?>" alt="Logo RT"><b>RT Digital</b></a>
  <a class="dwr-bell" href="<?= site_url($notify['target']??'warga') ?>" aria-label="<?= $dm_notice?$dm_notice.' pemberitahuan baru':'Tidak ada pemberitahuan baru' ?>"><?= $dm_svg['bell'] ?><?php if($dm_notice): ?><i><?= $dm_notice>99?'99+':$dm_notice ?></i><?php endif; ?></a>
  <details class="dwr-account dm-account"><summary aria-label="Profil dan pengaturan akun"><img src="<?= base_url(html_escape($dm_avatar)) ?>" alt="Foto profil <?= html_escape($dm_name) ?>"></summary><nav aria-label="Pengaturan akun"><a href="<?= site_url('warga/profil') ?>">Profil Saya</a><a href="<?= site_url('warga/password') ?>">Pengaturan Akun</a><a href="<?= logout_url('warga/logout') ?>">Keluar</a></nav></details>
  <div class="dwr-greet"><span>Assalamu’alaikum,</span><h1><?= html_escape($dm_name) ?></h1><p><?= $dm_svg['people'] ?>Warga RT Digital</p></div>
 </header>
 <main class="dwr-main" id="dm-main">
  <?php if($msg=$this->session->flashdata('notice')): ?><p class="dwr-notice" role="status"><?= html_escape($msg) ?></p><?php endif; ?>
  <nav class="dwr-grid" aria-label="Menu warga"><?php foreach($dm_menu as $it):if(!$dm_ok($it[0]))continue; ?><a href="<?= site_url($it[0]) ?>"><img src="<?= $dm_img($it[1]) ?>" alt="" aria-hidden="true"><span><?= html_escape($it[2]) ?></span></a><?php endforeach; ?></nav>
  <section class="dwr-stats" aria-label="Ringkasan lingkungan">
   <div><img src="<?= $dm_img('stat-warga.webp') ?>" alt="" aria-hidden="true"><small>Warga</small><b><?= $dm_num('residents') ?></b></div>
   <div><img src="<?= $dm_img('stat-kk.webp') ?>" alt="" aria-hidden="true"><small>KK</small><b><?= $dm_num('heads') ?></b></div>
   <div class="paid"><img src="<?= $dm_img('stat-iuran.webp') ?>" alt="" aria-hidden="true"><small>Iuran</small><b><?= $dm_num('dues_paid') ?></b></div>
   <div><img src="<?= $dm_img('stat-tunggakan.webp') ?>" alt="" aria-hidden="true"><small>Tunggakan</small><b><?= $dm_num('dues_unpaid') ?></b></div>
  </section>
  <section class="dwr-feeds" aria-label="Informasi terbaru">
   <article class="dwr-feed is-news"><header><img src="<?= $dm_img('feed-megaphone.webp') ?>" alt="" aria-hidden="true"><h2>Pengumuman</h2><a href="<?= site_url('pengumuman') ?>">Lihat Semua <?= $dm_svg['arrow'] ?></a></header><?= $dm_feed('pengumuman',$mobile_announcements[0]??NULL) ?></article>
   <article class="dwr-feed is-agenda"><header><img src="<?= $dm_img('feed-agenda.webp') ?>" alt="" aria-hidden="true"><h2>Agenda</h2><a href="<?= site_url('agenda') ?>">Lihat Semua <?= $dm_svg['arrow'] ?></a></header><?= $dm_feed('agenda',$mobile_events[0]??NULL) ?><img class="dwr-leaf" src="<?= $dm_img('agenda-leaf.webp') ?>" alt="" aria-hidden="true"></article>
  </section>
  <?php if($dm_ok('warga/layanan')): ?><a class="dwr-cta" href="<?= site_url('warga/layanan') ?>"><img src="<?= $dm_img('cta-art.webp') ?>" alt="" aria-hidden="true"><b>Ajukan Surat Online</b><strong><?= $dm_svg['send'] ?>Ajukan Sekarang <?= $dm_svg['arrow'] ?></strong></a><?php endif; ?>
 </main>
 <nav class="dwr-bottom" aria-label="Navigasi warga">
  <a class="is-active" href="<?= site_url('warga') ?>" aria-current="page"><?= $dm_svg['home'] ?><span>Beranda</span></a>
  <?php if($dm_ok('warga/layanan')): ?><a href="<?= site_url('warga/layanan') ?>"><?= $dm_svg['doc'] ?><span>Surat</span></a><a class="dwr-fab" href="<?= site_url('warga/ajukan') ?>" aria-label="Ajukan surat baru"><?= $dm_svg['plus'] ?></a><?php endif; ?>
  <?php if($dm_ok('warga/iuran')): ?><a href="<?= site_url('warga/iuran') ?>"><?= $dm_svg['wallet'] ?><span>Iuran</span></a><?php endif; ?>
  <button type="button" data-dm-more-open><?= $dm_svg['grid'] ?><span>Lainnya</span></button>
 </nav>
 <dialog class="dm-more dwr-more" id="dm-more" aria-labelledby="dm-more-title"><header><h2 id="dm-more-title">Menu Warga</h2><button type="button" id="dm-more-close" aria-label="Tutup menu">&times;</button></header><nav><?php foreach($dm_more_keys as $dm_key):$dm_item=$dm_all[$dm_key]??NULL;if(!$dm_item||!$dm_item['allowed'])continue; ?><a href="<?= site_url($dm_item['route']) ?>"><?= official_svg($dm_item['icon']) ?><span><?= html_escape($dm_item['label']) ?></span></a><?php endforeach; ?></nav><a class="dm-more-exit" href="<?= logout_url('warga/logout') ?>"><?= official_svg('back') ?>Keluar dari akun</a></dialog>
</div>
<script src="<?= base_url('assets/dashboard-mobile.js') ?>?v=<?= filemtime(FCPATH.'assets/dashboard-mobile.js') ?>" defer></script>
