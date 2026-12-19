<?php
$title='Riwayat Pengajuan | '.($settings['site_name']??'Sukamulya');
$citizen_letter_layout=TRUE; $citizen_shell=TRUE; $shell_active='letters';
$this->load->view('site/header',compact('title','settings','menu','citizen_letter_layout','citizen_shell','shell_active'));
$this->load->view('citizen/sidebar',compact('settings'));
$labels=array('draft'=>'Draf','diajukan'=>'Diajukan','diproses'=>'Diproses','disetujui'=>'Disetujui','ditolak'=>'Ditolak','selesai'=>'Selesai');
$tones=array('draft'=>'draft','diajukan'=>'pending','diproses'=>'pending','disetujui'=>'verified','selesai'=>'verified','ditolak'=>'unpaid');
$process=0;$approved=0;$rejected=0;
foreach($requests as $item){if(in_array($item['status'],array('diajukan','diproses'),TRUE))$process++;elseif(in_array($item['status'],array('disetujui','selesai'),TRUE))$approved++;elseif($item['status']==='ditolak')$rejected++;}
$csrf='<input type="hidden" name="'.$this->security->get_csrf_token_name().'" value="'.$this->security->get_csrf_hash().'">';
?>
<link rel="stylesheet" href="<?= base_url('assets/citizen-dues-v3.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-dues-v3.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-pages-v3.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-pages-v3.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-red.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-red.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/mobile-warm.css') ?>?v=<?= filemtime(FCPATH.'assets/mobile-warm.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-history-mobile.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-history-mobile.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-history-mockup.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-history-mockup.css') ?>">
<?php
/* ---- Versi HP (<=600px), mockup 18 Des 2026: header krem + emblem, kartu ringkasan, filter, daftar kartu. Desktop memakai tabel di bawah. ---- */
$this->load->helper('content_form'); // cfx_date()
$hsm_tone=array('draft'=>'draft','diajukan'=>'pending','diproses'=>'pending','disetujui'=>'ok','selesai'=>'ok','ditolak'=>'no');
?>
<main class="letter-page cdx-page crd-page crd-history mw-page">
 <header class="mw-header mw-only"><?php $this->load->view('site/mobile_brand_header',array('settings'=>$settings)); ?></header>
 <section class="hsm mw-only" id="hsm" aria-label="Riwayat pengajuan surat">
 <a class="hsm-back app-back" href="<?= site_url('warga') ?>"><?= official_svg('back') ?>Kembali</a>
  <?php if($this->session->flashdata('notice')): ?><div class="portal-success hsm-flash"><?= html_escape($this->session->flashdata('notice')) ?></div><?php endif; ?>
  <div class="hsm-hero">
   <span class="hsm-hero-ic" aria-hidden="true"><?= official_svg('doc') ?><i><?= official_svg('clock') ?></i></span>
   <div class="hsm-hero-tx"><h1>Riwayat <b>Pengajuan</b></h1><p>Pantau status dan kelola pengajuan surat Anda.</p></div>
   <img class="hsm-hero-art" src="<?= base_url('assets/mockup/citizen-history-hero-mock.webp') ?>" alt="" aria-hidden="true">
  </div>
  <div class="hsm-metrics" aria-label="Ringkasan pengajuan">
   <div class="t-blue"><span><?= official_svg('doc') ?></span><p><small>Total</small><b><?= count($requests) ?></b></p></div>
   <div class="t-orange"><span><?= official_svg('clock') ?></span><p><small>Dalam Proses</small><b><?= $process ?></b></p></div>
   <div class="t-green"><span><?= official_svg('check') ?></span><p><small>Disetujui</small><b><?= $approved ?></b></p></div>
   <div class="t-red"><span><?= official_svg('close') ?></span><p><small>Ditolak</small><b><?= $rejected ?></b></p></div>
  </div>
  <div class="hsm-filter" data-table-filter="hsm-list">
   <label class="hsm-search"><?= official_svg('search') ?><input data-filter="search" type="search" placeholder="Cari pengajuan surat..." aria-label="Cari pengajuan surat"></label>
   <a class="hsm-new" href="<?= site_url('warga/layanan') ?>"><?= official_svg('plus') ?>Buat Pengajuan Baru</a>
   <details class="hsm-advanced">
    <summary><span><?= official_svg('filter') ?><b>Filter pengajuan</b><small>Jenis, status, dan tanggal</small></span><?= official_svg('chev-right') ?></summary>
   <div class="hsm-selects">
    <select data-filter="jenis" aria-label="Filter jenis surat"><option value="">Semua Jenis</option><?php foreach($catalog as $key=>$letter): ?><option value="<?= html_escape(mb_strtolower($key)) ?>"><?= html_escape($letter[0]) ?></option><?php endforeach; ?></select>
    <select data-filter="status" aria-label="Filter status"><option value="">Semua Status</option><?php foreach($labels as $key=>$label): ?><option value="<?= $key ?>"><?= $label ?></option><?php endforeach; ?></select>
   </div>
   <div class="hsm-range"><label><?= official_svg('calendar') ?><input data-filter="from" type="date" aria-label="Dari tanggal"></label><span aria-hidden="true">–</span><label><?= official_svg('calendar') ?><input data-filter="to" type="date" aria-label="Sampai tanggal"></label></div>
   </details>
  </div>
  <div class="hsm-listcard">
  <h2 class="hsm-title"><span aria-hidden="true"><?= official_svg('doc') ?></span><b>Daftar Pengajuan</b><small><?= count($requests) ?> pengajuan</small></h2>
  <ul class="hsm-list" id="hsm-list">
  <?php foreach($requests as $item): $name=$catalog[$item['type']][0]??$item['subject']; $tone=$hsm_tone[$item['status']]??'pending'; $open=site_url($item['status']==='draft'?'warga/draft/'.(int)$item['id']:'warga/pengajuan/'.(int)$item['id']); ?>
   <li class="hsm-item tone-<?= $tone ?>" data-row data-search="<?= html_escape(mb_strtolower($name.' '.$item['purpose'])) ?>" data-jenis="<?= html_escape(mb_strtolower($item['type'])) ?>" data-status="<?= html_escape($item['status']) ?>" data-date="<?= date('Y-m-d',strtotime($item['created_at'])) ?>">
    <a class="hsm-rowlink" href="<?= $open ?>" aria-label="Buka <?= html_escape($name) ?>, status <?= html_escape($labels[$item['status']]??ucfirst($item['status'])) ?>">
     <span class="hsm-ic" aria-hidden="true"><?= official_svg('doc') ?></span>
     <div class="hsm-main"><strong><?= html_escape($name) ?></strong><small><?= official_svg('calendar') ?><?= cfx_date($item['created_at']) ?></small></div>
     <span class="hsm-badge tone-<?= $tone ?>"><?= $labels[$item['status']]??html_escape(ucfirst($item['status'])) ?></span>
     <span class="hsm-chevron" aria-hidden="true"><?= official_svg('chev-right') ?></span>
    </a>
   </li>
  <?php endforeach; ?>
   <li class="hsm-empty" data-empty-row<?= $requests?' hidden':'' ?>><?php if($requests): ?><p>Tidak ada pengajuan yang cocok dengan filter.</p><?php else: ?><img src="<?= base_url('assets/mockup/citizen-history-empty.webp') ?>" alt=""><strong>Belum ada pengajuan surat.</strong><p>Ajukan surat yang Anda butuhkan melalui menu Pengajuan Surat.</p><?php endif; ?></li>
  </ul>
  </div>
 </section>
<div class="cdx-wrap">
 <?php $this->load->view('citizen/topbar',array('crumbs'=>array(array('Beranda','warga'),array('Layanan Warga','warga/layanan'),array('Riwayat Pengajuan','')))); ?>
 <section class="cdx-hero cpx-warm"><img src="<?= base_url('assets/mockup/citizen-history-hero.webp') ?>" alt=""><span class="cdx-hero-icon"><?= official_svg('clock') ?></span><div><h1>Riwayat <b>Pengajuan</b></h1><p>Pantau status dan kelola pengajuan surat Anda dengan mudah.</p></div></section>
 <?php if($this->session->flashdata('notice')): ?><div class="portal-success cdx-flash"><?= html_escape($this->session->flashdata('notice')) ?></div><?php endif; ?>
 <section class="cdx-metrics four" aria-label="Ringkasan pengajuan">
  <article class="blue"><span class="cdx-icon"><?= official_svg('doc') ?></span><div><small>Total Pengajuan</small><strong><?= count($requests) ?></strong><em>Semua pengajuan</em></div></article>
  <article class="orange"><span class="cdx-icon"><?= official_svg('clock') ?></span><div><small>Dalam Proses</small><strong><?= $process ?></strong><em>Sedang diproses</em></div></article>
  <article class="green"><span class="cdx-icon"><?= official_svg('check-circle') ?></span><div><small>Disetujui</small><strong><?= $approved ?></strong><em>Pengajuan disetujui</em></div></article>
  <article class="red"><span class="cdx-icon"><?= official_svg('close') ?></span><div><small>Ditolak</small><strong><?= $rejected ?></strong><em>Pengajuan ditolak</em></div></article>
 </section>
 <section class="cdx-card cpx-filters" data-table-filter="cpx-history">
  <label class="cpx-search"><?= official_svg('search') ?><input data-filter="search" type="search" placeholder="Cari pengajuan surat..." aria-label="Cari pengajuan surat"></label>
  <select data-filter="jenis" aria-label="Filter jenis surat"><option value="">Semua Jenis</option><?php foreach($catalog as $key=>$letter): ?><option value="<?= html_escape($key) ?>"><?= html_escape($letter[0]) ?></option><?php endforeach; ?></select>
  <select data-filter="status" aria-label="Filter status"><option value="">Semua Status</option><?php foreach($labels as $key=>$label): ?><option value="<?= $key ?>"><?= $label ?></option><?php endforeach; ?></select>
  <div class="cpx-range"><?= official_svg('calendar') ?><input data-filter="from" type="date" aria-label="Dari tanggal"><span>–</span><input data-filter="to" type="date" aria-label="Sampai tanggal"></div>
  <a class="cdx-report crd-btn-solid" href="<?= site_url('warga/layanan') ?>"><?= official_svg('plus') ?>Buat Pengajuan Baru</a>
 </section>
 <section class="cdx-card">
  <header class="cdx-head"><span class="red"><?= official_svg('doc') ?></span><div><h2>Daftar Riwayat Pengajuan</h2><p>Berikut adalah daftar pengajuan surat yang pernah Anda ajukan.</p></div></header>
  <div class="cdx-scroll"><table class="cdx-table"><thead><tr><th>No</th><th>Tanggal</th><th>Jenis Surat</th><th>Keperluan</th><th>Status</th><th>Bukti / Catatan</th><th>Aksi</th></tr></thead><tbody id="cpx-history">
  <?php foreach($requests as $n=>$item): $name=$catalog[$item['type']][0]??$item['subject']; ?>
   <tr data-row data-search="<?= html_escape(mb_strtolower($name.' '.$item['purpose'])) ?>" data-jenis="<?= html_escape(mb_strtolower($item['type'])) ?>" data-status="<?= html_escape($item['status']) ?>" data-date="<?= date('Y-m-d',strtotime($item['created_at'])) ?>"><td><?= $n+1 ?></td><td><?= cfx_date($item['created_at']) ?></td><td><strong class="cpx-strong"><?= html_escape($name) ?></strong></td><td><?= html_escape($item['purpose']?:'—') ?></td><td><span class="cdx-badge <?= $tones[$item['status']]??'pending' ?>"><?= $labels[$item['status']]??html_escape(ucfirst($item['status'])) ?></span></td><td class="cdx-note"><?php if($item['status']==='disetujui'&&$item['letter_number']): ?><a href="<?= site_url('warga/surat/'.(int)$item['id']) ?>" target="_blank" rel="noopener">Lihat Surat</a><?php endif; ?><?php if($item['admin_note']): ?><small><?= html_escape($item['admin_note']) ?></small><?php elseif(!($item['status']==='disetujui'&&$item['letter_number'])): ?>—<?php endif; ?></td><td><span class="cpx-actions"><a class="cpx-detail" href="<?= site_url($item['status']==='draft'?'warga/draft/'.(int)$item['id']:'warga/pengajuan/'.(int)$item['id']) ?>"><?= $item['status']==='draft'?'Lanjutkan':'Detail' ?></a><form method="post" action="<?= site_url('warga/pengajuan/'.(int)$item['id'].'/hapus') ?>" onsubmit="return confirm('Hapus pengajuan ini beserta dokumen terkait? Tindakan ini tidak dapat dibatalkan.')"><?= $csrf ?><button type="submit" class="cpx-delete" aria-label="Hapus pengajuan <?= html_escape($name) ?>">Hapus</button></form></span></td></tr>
  <?php endforeach; ?>
   <tr data-empty-row<?= $requests?' hidden':'' ?>><td colspan="7" class="cpx-empty"><?php if($requests): ?><p>Tidak ada pengajuan yang cocok dengan filter.</p><?php else: ?><img src="<?= base_url('assets/mockup/citizen-history-empty.webp') ?>" alt=""><strong>Belum ada pengajuan surat.</strong><p>Ajukan surat yang Anda butuhkan melalui menu Pengajuan Surat.</p><a class="cdx-report" href="<?= site_url('warga/layanan') ?>"><?= official_svg('send') ?>Buat Pengajuan Pertama</a><?php endif; ?></td></tr>
  </tbody></table></div>
 </section>
</div><?php $this->load->view('citizen/red_deco'); ?></main>
<script src="<?= base_url('assets/citizen-table-filter.js') ?>?v=<?= filemtime(FCPATH.'assets/citizen-table-filter.js') ?>"></script>
<?php $this->load->view('site/footer',array('settings'=>$settings,'citizen_shell'=>FALSE)); ?>
