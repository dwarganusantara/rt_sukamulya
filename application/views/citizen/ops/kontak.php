<?php
// Versi HP (mockup 18 Des 2026): blok .ckm khusus layar <=600px; desktop memakai tampilan lama di bawahnya.
$groups = array(); foreach ($items as $c) $groups[$c['is_emergency'] ? 'darurat' : $c['category']][] = $c;
$ckm_tel = function ($phone) { return preg_replace('/[^0-9+]/', '', (string) $phone); };
$ckm_phone = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>';
?>
<link rel="stylesheet" href="<?= base_url('assets/mobile-orange-shell.css') ?>?v=<?= filemtime(FCPATH.'assets/mobile-orange-shell.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-kontak-mobile.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-kontak-mobile.css') ?>">
<main class="letter-page cdx-page crd-page crd-ops ckm-page mos-page"><div class="cdx-wrap">
 <section class="ckm mw-only" aria-labelledby="ckm-h1">
  <a class="ckm-back" href="<?= site_url('warga') ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Kembali</a>
  <div class="ckm-hero">
   <span class="ckm-hero-ic" aria-hidden="true"><?= $ckm_phone ?></span>
   <div><h1 id="ckm-h1">Kontak <b>Penting</b></h1><p>Nomor layanan di sekitar lingkungan RT. Ketuk nomor untuk langsung menelepon dari ponsel.</p></div>
   <svg class="ckm-book" viewBox="0 0 120 120" aria-hidden="true"><path d="M20 92c-8-10-6-26 6-30 4 12 2 22-6 30z" fill="#5fb83a"/><path d="M22 100c-12-2-18-14-12-22 10 4 14 14 12 22z" fill="#4aa52c"/><rect x="34" y="16" width="66" height="86" rx="10" fill="#e8821a" transform="rotate(8 67 59)"/><rect x="30" y="12" width="66" height="86" rx="10" fill="#f9a73a" transform="rotate(8 63 55)"/><rect x="92" y="30" width="8" height="12" rx="3" fill="#ef4f8f" transform="rotate(8 96 36)"/><rect x="90" y="48" width="8" height="12" rx="3" fill="#3aa0ef" transform="rotate(8 94 54)"/><rect x="88" y="66" width="8" height="12" rx="3" fill="#f4c81c" transform="rotate(8 92 72)"/><g fill="none" stroke="#8b939e" stroke-width="4" stroke-linecap="round"><path d="M34 26h-8M32 40h-8M30 54h-8M28 68h-8M26 82h-8"/></g><circle cx="64" cy="55" r="20" fill="#fde2b8" opacity=".55"/><path d="M57 45c1-1 3-1 4 0l3 4c1 1 1 3 0 4l-2 2c2 4 5 7 9 9l2-2c1-1 3-1 4 0l4 3c1 1 1 3 0 4l-2 3c-2 2-5 2-8 1-9-4-15-10-19-19-1-3-1-6 1-8z" fill="#fff"/></svg>
  </div>
  <div class="ckm-sos" role="note">
   <svg class="ckm-sos-ic" viewBox="0 0 48 48" aria-hidden="true"><g stroke="#e3172f" stroke-width="3" stroke-linecap="round"><path d="M24 3v5M9 9l3.5 3.5M39 9l-3.5 3.5M3 22h5M40 22h5"/></g><path d="M12 34V25a12 12 0 0 1 24 0v9z" fill="#e3172f"/><path d="M17 25a7 7 0 0 1 7-7" fill="none" stroke="#ff8a96" stroke-width="3" stroke-linecap="round"/><rect x="8" y="34" width="32" height="7" rx="3" fill="#c40f24"/></svg>
   <div><strong>Darurat Nasional:</strong><p><a href="tel:110">Polisi 110</a><i aria-hidden="true">&middot;</i><a href="tel:113">Pemadam Kebakaran 113</a><i aria-hidden="true">&middot;</i><span><a href="tel:118">Ambulans 118</a> / <a href="tel:119" aria-label="Ambulans 119">119</a></span></p></div>
  </div>
  <h2 class="ckm-title">Daftar Kontak Penting</h2>
  <?php if ($items): foreach ($groups as $cat => $rows): ?>
  <section class="ckm-group" aria-label="<?= html_escape($categories[$cat] ?? ucfirst($cat)) ?>">
   <h3<?= $cat === 'darurat' ? ' class="is-sos"' : '' ?>><?= html_escape($categories[$cat] ?? ucfirst($cat)) ?></h3>
   <ul>
    <?php foreach ($rows as $c): $tel = $ckm_tel($c['phone']); ?>
    <li class="ckm-item<?= $c['is_emergency'] ? ' is-sos' : '' ?>">
     <span class="ckm-item-ic" aria-hidden="true"><?= $ckm_phone ?></span>
     <div><strong><?= html_escape($c['name']) ?></strong><?php foreach (array('service_hours', 'address', 'note') as $k): if (!empty($c[$k])): ?><small><?= html_escape($c[$k]) ?></small><?php endif; endforeach; ?></div>
     <?php if ($tel !== ''): ?><a class="ckm-call" href="tel:<?= html_escape($tel) ?>" aria-label="Telepon <?= html_escape($c['name']) ?>, <?= html_escape($c['phone']) ?>"><?= $ckm_phone ?><span><?= html_escape($c['phone']) ?></span></a><?php endif; ?>
    </li>
    <?php endforeach; ?>
   </ul>
  </section>
  <?php endforeach; else: ?>
  <div class="ckm-empty">
   <svg class="ckm-empty-art" viewBox="0 0 120 110" aria-hidden="true"><g stroke="#f4b81c" stroke-width="4" stroke-linecap="round"><path d="M96 10l-3 9M108 22l-9 4M110 36l-9-1"/></g><rect x="14" y="16" width="66" height="84" rx="8" fill="#dbe4f2"/><rect x="20" y="22" width="54" height="72" rx="5" fill="#f4f7fc"/><rect x="34" y="8" width="26" height="14" rx="5" fill="#f5a524"/><circle cx="47" cy="11" r="3" fill="#fff"/><g fill="#9fb0cb"><circle cx="32" cy="40" r="5"/><path d="M24 54a8 7 0 0 1 16 0z"/><circle cx="32" cy="64" r="5"/><path d="M24 78a8 7 0 0 1 16 0z"/></g><g fill="#b9c7dd"><rect x="44" y="38" width="22" height="4" rx="2"/><rect x="44" y="46" width="18" height="4" rx="2"/><rect x="44" y="62" width="22" height="4" rx="2"/><rect x="44" y="70" width="14" height="4" rx="2"/></g><circle cx="80" cy="84" r="16" fill="#47b23a"/><path d="M80 76v16M72 84h16" stroke="#fff" stroke-width="4.5" stroke-linecap="round"/></svg>
   <p>Pengurus belum menambahkan kontak penting.</p>
   <a class="ckm-add" href="<?= site_url('warga/pengaduan/buat') ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Usulkan Kontak</a>
  </div>
  <?php endif; ?>
 </section>
 <?php $this->load->view('citizen/topbar', array('crumbs' => array(array('Beranda', 'warga'), array('Kontak Penting', '')))); ?>
 <section class="cdx-hero cpx-warm"><span class="cdx-hero-icon"><?= official_svg('phone') ?></span><div><h1>Kontak Penting</h1><p>Nomor layanan di sekitar lingkungan RT. Ketuk nomor untuk langsung menelepon dari ponsel.</p></div></section>
 <div class="ops-note red"><strong>Darurat nasional:</strong> Polisi <a href="tel:110">110</a> · Pemadam Kebakaran <a href="tel:113">113</a> · Ambulans <a href="tel:118">118</a> / <a href="tel:119">119</a></div>
 <?php foreach ($groups as $cat => $rows): ?>
  <section class="cdx-card">
   <header class="cdx-head"><span class="<?= $cat === 'darurat' ? 'red' : 'blue' ?>"><?= official_svg($cat === 'darurat' ? 'alert' : 'phone') ?></span><div><h2><?= html_escape($categories[$cat] ?? ucfirst($cat)) ?></h2></div></header>
   <div class="cpo-contacts">
    <?php foreach ($rows as $c): ?><article class="cpo-contact<?= $c['is_emergency'] ? ' emergency' : '' ?>"><strong><?= html_escape($c['name']) ?></strong><?php if ($c['service_hours']): ?><small><?= html_escape($c['service_hours']) ?></small><?php endif; ?><?php if ($c['address']): ?><small><?= html_escape($c['address']) ?></small><?php endif; ?><?php if ($c['note']): ?><small><?= html_escape($c['note']) ?></small><?php endif; ?>
     <a class="ops-btn small" href="tel:<?= html_escape(preg_replace('/[^0-9+]/', '', $c['phone'])) ?>"><?= official_svg('phone') ?> <?= html_escape($c['phone']) ?></a></article><?php endforeach; ?>
   </div>
  </section>
 <?php endforeach; ?>
 <?php if (!$items): ?><section class="cdx-card"><p class="ops-muted">Pengurus belum menambahkan kontak penting.</p></section><?php endif; ?>
</div><?php $this->load->view('citizen/red_deco'); ?></main>
