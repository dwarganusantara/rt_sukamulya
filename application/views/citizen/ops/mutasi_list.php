<link rel="stylesheet" href="<?= base_url('assets/citizen-mutation-mobile.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-mutation-mobile.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/mobile-warm.css') ?>?v=<?= filemtime(FCPATH.'assets/mobile-warm.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-mutation-compact.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-mutation-compact.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-mutation-mockup.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-mutation-mockup.css') ?>">
<header class="mw-header mw-only mtx-mobile-brand"><?php $this->load->view('site/mobile_brand_header',array('settings'=>$settings)); ?></header>
<main class="letter-page cdx-page crd-page crd-ops mtx-page" id="mtx"><div class="cdx-wrap">
 <?php $this->load->view('citizen/topbar', array('crumbs' => array(array('Beranda', 'warga'), array('Data Keluarga', 'warga/keluarga'), array('Mutasi Data', '')))); ?>
 <section class="cdx-hero cpx-warm mtx-hero">
  <span class="cdx-hero-icon"><?= official_svg('people') ?></span>
  <div><h1>Mutasi Data <b>Keluarga</b></h1><p>Kelola perubahan data anggota keluarga dengan mudah dan cepat.</p></div>
  <img src="<?= base_url('assets/mockup/family-hero-v3.webp') ?>" alt="" aria-hidden="true" width="1536" height="1024">
 </section>
 <?php $this->load->view('citizen/ops/_flash'); ?>
 <?php if (!$family): ?>
  <section class="cdx-card mtx-no-family"><p class="ops-note">Data Kartu Keluarga Anda belum terverifikasi. Ajukan data KK terlebih dahulu; mutasi hanya bisa diajukan untuk keluarga terverifikasi.</p><a class="cdx-report" href="<?= site_url('warga/keluarga') ?>"><?= official_svg('people') ?>Buka Data Keluarga</a></section>
 <?php else: ?>
  <section class="cdx-card mtx-submit">
   <header class="cdx-head"><span class="orange"><?= official_svg('plus') ?></span><div><h2>Ajukan Mutasi Baru</h2><p>Pilih jenis perubahan data yang ingin dilaporkan.</p></div></header>
   <div class="cpo-types mtx-types">
    <?php
    $hints = array(
      'masuk' => 'Tambahkan anggota keluarga baru.',
      'pindah' => 'Keluarga pindah keluar dari RT.',
      'meninggal' => 'Laporkan anggota keluarga yang meninggal.',
      'ubah_data' => 'Perbaiki data anggota keluarga.',
      'ubah_alamat' => 'Ubah alamat tempat tinggal keluarga.'
    );
    $tiles = array(
      'masuk' => array('people','green'),
      'pindah' => array('home','blue'),
      'meninggal' => array('person','purple'),
      'ubah_data' => array('pencil','amber'),
      'ubah_alamat' => array('pin','rose')
    );
    ?>
    <?php foreach ($types as $k => $label): $tile = $tiles[$k] ?? array('doc','blue'); ?>
     <a class="cpo-type mtx-type mtx-<?= html_escape($tile[1]) ?>" href="<?= site_url('warga/mutasi/ajukan?jenis=' . $k) ?>">
      <span class="mtx-type-icon"><?= official_svg($tile[0]) ?><?php if($k==='masuk'): ?><i aria-hidden="true">+</i><?php endif; ?></span>
      <span class="mtx-type-copy"><strong><?= html_escape($label) ?></strong><small><?= html_escape($hints[$k]) ?></small></span>
      <span class="mtx-type-arrow" aria-hidden="true"><?= official_svg('chev-right') ?></span>
     </a>
    <?php endforeach; ?>
   </div>
  </section>
 <?php endif; ?>
 <section class="cdx-card mtx-history" id="riwayat">
  <header class="cdx-head"><span class="blue"><?= official_svg('clock') ?></span><div><h2>Riwayat Mutasi</h2><p>Lihat semua pengajuan mutasi data keluarga.</p></div><a class="mtx-history-link" href="#mtx-history-list"><?= official_svg('list') ?>Lihat Riwayat</a></header>
  <div class="cdx-scroll" id="mtx-history-list"><table class="cdx-table ops-table stack"><thead><tr><th>Kode</th><th>Tanggal</th><th>Jenis</th><th>Anggota</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach ($items as $it): $prop = json_decode($it['proposed_values_json'], TRUE) ?: array(); ?>
   <tr><td data-label="Kode"><strong>MUT-<?= str_pad((int) $it['id'], 6, '0', STR_PAD_LEFT) ?></strong></td><td data-label="Tanggal"><?= ops_date($it['created_at']) ?></td><td data-label="Jenis"><?= html_escape($types[$it['mutation_type']] ?? '') ?></td><td data-label="Anggota"><?= html_escape($member_names[(int) $it['member_id']] ?? ($prop['nama_lengkap'] ?? 'Data keluarga')) ?></td><td data-label="Status"><?= ops_badge($it['status'], $labels, $tones) ?></td><td data-label="Aksi"><a class="cpx-detail" href="<?= site_url('warga/mutasi/' . (int) $it['id']) ?>">Detail</a></td></tr>
  <?php endforeach; if (!$items): ?><tr class="mtx-empty-row"><td colspan="6" class="ops-empty"><span><?= official_svg('doc') ?></span>Belum ada pengajuan mutasi.</td></tr><?php endif; ?>
  </tbody></table></div>
 </section>
</div><?php $this->load->view('citizen/red_deco'); ?></main>
