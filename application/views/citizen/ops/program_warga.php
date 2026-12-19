<?php
// Ikon tambahan versi HP (mockup 18 Des 2026); disembunyikan di desktop oleh citizen-program-mobile.css.
$cwp_svg = function ($d) { return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>'; };
$cwp_target = $cwp_svg('<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/><path d="M15 9l5-5M17 4h3v3"/>');
$cwp_coins = $cwp_svg('<ellipse cx="9" cy="7" rx="6" ry="2.5"/><path d="M3 7v4c0 1.4 2.7 2.5 6 2.5s6-1.1 6-2.5V7M3 11v4c0 1.4 2.7 2.5 6 2.5 1 0 2-.1 2.8-.3"/><ellipse cx="16" cy="15" rx="5" ry="2.2"/><path d="M11 15v3c0 1.2 2.2 2.2 5 2.2s5-1 5-2.2v-3"/>');
$cwp_bars = '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="13" width="5" height="8" rx="1.2" fill="currentColor"/><rect x="10" y="8" width="5" height="13" rx="1.2" fill="currentColor"/><rect x="17" y="3" width="5" height="18" rx="1.2" fill="currentColor"/></svg>';
?>
<link rel="stylesheet" href="<?= base_url('assets/mobile-orange-shell.css') ?>?v=<?= filemtime(FCPATH.'assets/mobile-orange-shell.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-program-mobile.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-program-mobile.css') ?>">
<main class="letter-page cdx-page crd-page crd-ops cwp-page mos-page"><div class="cdx-wrap">
 <?php $this->load->view('citizen/topbar', array('crumbs' => array(array('Beranda', 'warga'), array('Program Kerja', '')))); ?>
 <section class="cdx-hero cpx-warm cwp-hero"><span class="cdx-hero-icon"><?= official_svg('briefcase') ?></span><div><h1>Program <b>Kerja</b></h1><p>Pantau rencana, pelaksanaan, dan perkembangan program kerja pengurus lingkungan.</p></div><img class="cwp-hero-art" src="<?= base_url('assets/img/program/mw-prog-house.webp') ?>" alt="" aria-hidden="true" width="296" height="170"></section>
 <section class="cwp-stats" aria-label="Ringkasan program kerja">
  <div><span class="active"><?= official_svg('clock') ?></span><strong><?= (int) $counts['aktif'] ?></strong><small>Sedang berjalan</small></div>
  <div><span class="paused"><?= official_svg('clock') ?></span><strong><?= (int) $counts['ditunda'] ?></strong><small>Ditunda</small></div>
  <div><span class="done"><?= official_svg('check-circle') ?></span><strong><?= (int) $counts['selesai'] ?></strong><small>Selesai</small></div>
 </section>
 <section class="cwp-list" aria-label="Daftar program kerja">
 <?php foreach ($items as $item): $progress = max(0, min(100, (int) $item['progress'])); ?>
  <article class="cdx-card cwp-card">
   <header><span class="cwp-icon" aria-hidden="true"><?= official_svg('briefcase') ?></span><div><small><?= html_escape($categories[$item['category']] ?? $item['category']) ?></small><h2><?= html_escape($item['title']) ?></h2></div><?= ops_badge($item['status'], $labels, $tones) ?></header>
   <?php if ($item['description']): ?><p class="cwp-desc"><?= nl2br(html_escape($item['description'])) ?></p><?php endif; ?>
   <dl class="cwp-meta"><div><i class="cwp-mi" aria-hidden="true"><?= official_svg('calendar') ?></i><dt>Periode</dt><dd><?= ops_date($item['period_start']) ?> – <?= ops_date($item['period_end']) ?></dd></div><div><i class="cwp-mi" aria-hidden="true"><?= official_svg('person') ?></i><dt>Penanggung Jawab</dt><dd><?= html_escape($item['pic'] ?: 'Pengurus RT') ?></dd></div><?php if ($item['target']): ?><div><i class="cwp-mi" aria-hidden="true"><?= $cwp_target ?></i><dt>Sasaran</dt><dd><?= html_escape($item['target']) ?></dd></div><?php endif; ?></dl>
   <div class="cwp-progress"><div><strong><i class="cwp-mi" aria-hidden="true"><?= $cwp_bars ?></i>Progres pelaksanaan</strong><b><?= $progress ?>%</b></div><span><i style="width:<?= $progress ?>%"></i></span></div>
   <?php if ((float) $item['budget'] > 0): ?><footer><span><i class="cwp-mi" aria-hidden="true"><?= $cwp_coins ?></i>Anggaran <strong><?= ops_money($item['budget']) ?></strong></span><span><i class="cwp-mi" aria-hidden="true"><?= official_svg('wallet') ?></i>Realisasi <strong><?= ops_money($item['realization']) ?></strong></span></footer><?php endif; ?>
  </article>
 <?php endforeach; if (!$items): ?>
  <div class="cdx-card cwp-empty"><?= official_svg('briefcase') ?><h2>Belum ada program kerja</h2><p>Program yang sudah aktif akan ditampilkan di halaman ini.</p></div>
 <?php endif; ?>
 </section>
</div><?php $this->load->view('citizen/red_deco'); ?></main>
