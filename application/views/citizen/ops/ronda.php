<?php
$this->load->helper('official_icons');
$rwm_days = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
$rwm_months = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
$rwm_date = function ($date) use ($rwm_days, $rwm_months) {
    $time = strtotime($date);
    return $rwm_days[(int) date('w', $time)] . ', ' . date('j', $time) . ' ' . $rwm_months[(int) date('n', $time)] . ' ' . date('Y', $time);
};
$rwm_times = array('shift_1' => '22.00 – 01.00', 'shift_2' => '01.00 – 04.00', 'penuh' => '22.00 – 04.00');
$rwm_starts = array('shift_1' => '22:00', 'shift_2' => '01:00', 'penuh' => '22:00');
$rwm_next = NULL;
foreach ($mine as $rwm_item) {
    if ($rwm_item['patrol_date'] >= date('Y-m-d')) {$rwm_next = $rwm_item; break;}
}
$rwm_citizen_id = (int) $this->session->userdata('citizen_id');
?>
<link rel="stylesheet" href="<?= base_url('assets/citizen-ronda-mobile.css') ?>?v=<?= filemtime(FCPATH . 'assets/citizen-ronda-mobile.css') ?>">
<main class="letter-page cdx-page crd-page crd-ops rwm-page"><div class="cdx-wrap rwm-wrap">
 <?php $this->load->view('citizen/topbar', array('crumbs' => array(array('Beranda', 'warga'), array('Jadwal Ronda', '')))); ?>

 <div class="rwm-desktop">
  <section class="cdx-hero cpx-warm crd-hero"><span class="crd-hero-art crd-hero-art--scene" aria-hidden="true"><img src="<?= base_url('assets/img/dashboard/footer-banner-v2.webp') ?>" alt=""></span><span class="cdx-hero-icon"><?= official_svg('shield') ?></span><div><h1>Jadwal <b>Ronda</b></h1><p>Lihat jadwal piket keamanan lingkungan. Jika Anda bertugas, lakukan check-in saat tiba di pos dan check-out setelah selesai.</p></div></section>
  <?php $this->load->view('citizen/ops/_flash'); ?>
  <section class="cdx-card">
   <header class="cdx-head"><span class="red"><?= official_svg('person') ?></span><div><h2>Jadwal saya</h2><p>Check-in kehadiran tersedia mulai 1 jam sebelum shift dimulai.</p></div></header>
   <div class="cdx-scroll"><table class="cdx-table ops-table stack"><thead><tr><th>Tanggal</th><th>Shift</th><th>Pos</th><th>Kehadiran</th><th>Aksi</th></tr></thead><tbody>
   <?php foreach ($mine as $s): ?>
    <tr><td data-label="Tanggal"><?= ops_date($s['patrol_date']) ?></td><td data-label="Shift"><?= html_escape($shifts[$s['shift']] ?? '') ?></td><td data-label="Pos"><?= html_escape($s['post_location']) ?></td>
     <td data-label="Kehadiran"><?= ops_badge($s['attendance'], $attendance, $attendance_tones) ?><?= $s['check_in'] ? '<small>Masuk ' . date('H:i', strtotime($s['check_in'])) . ($s['check_out'] ? ' · Keluar ' . date('H:i', strtotime($s['check_out'])) : '') . '</small>' : '' ?></td>
     <td data-label="Aksi"><?php if (!$s['check_in']): ?><form method="post"><?= ops_csrf() ?><input type="hidden" name="schedule_id" value="<?= (int) $s['id'] ?>"><input type="hidden" name="act" value="checkin"><button class="ops-btn small" type="submit">Check-in</button></form>
      <?php elseif (!$s['check_out']): ?><form method="post"><?= ops_csrf() ?><input type="hidden" name="schedule_id" value="<?= (int) $s['id'] ?>"><input type="hidden" name="act" value="checkout"><button class="ops-btn outline small" type="submit">Check-out</button></form><?php else: ?>Selesai<?php endif; ?></td></tr>
   <?php endforeach; if (!$mine): ?><tr><td colspan="5" class="ops-empty">Anda tidak memiliki jadwal ronda dalam waktu dekat.</td></tr><?php endif; ?>
   </tbody></table></div>
  </section>
  <section class="cdx-card">
   <header class="cdx-head"><span class="red"><?= official_svg('calendar') ?></span><div><h2>Jadwal 7 hari ke depan</h2><p>Petugas ronda lingkungan RT.</p></div></header>
   <div class="cdx-scroll"><table class="cdx-table ops-table stack"><thead><tr><th>Tanggal</th><th>Shift</th><th>Pos</th><th>Petugas</th></tr></thead><tbody>
   <?php foreach ($all as $s): ?><tr><td data-label="Tanggal"><?= ops_date($s['patrol_date']) ?></td><td data-label="Shift"><?= html_escape($shifts[$s['shift']] ?? '') ?></td><td data-label="Pos"><?= html_escape($s['post_location']) ?></td><td data-label="Petugas"><?= html_escape($s['officer_name']) ?></td></tr><?php endforeach; ?>
   <?php if (!$all): ?><tr><td colspan="4" class="ops-empty">Jadwal belum tersedia.</td></tr><?php endif; ?>
   </tbody></table></div>
  </section>
 </div>

 <div class="rwm-mobile">
  <section class="rwm-hero">
   <span class="rwm-hero-icon" aria-hidden="true"><?= official_svg('shield') ?></span>
   <div><h1>Jadwal <b>Ronda</b></h1><p>Lihat jadwal piket keamanan lingkungan, cek giliran Anda, dan rencana ronda ke depan.</p></div>
  </section>
  <?php $this->load->view('citizen/ops/_flash'); ?>

  <section class="rwm-card rwm-mine">
   <header class="rwm-heading"><span class="is-red" aria-hidden="true"><?= official_svg('person') ?></span><div><h2>Jadwal saya</h2><p>Cek jadwal ronda Anda dalam waktu dekat.</p></div></header>
   <?php if ($rwm_next):
       $rwm_start = strtotime($rwm_next['patrol_date'] . ' ' . ($rwm_starts[$rwm_next['shift']] ?? '22:00') . ($rwm_next['shift'] === 'shift_2' ? ' +1 day' : ''));
       $rwm_can_checkin = time() >= $rwm_start - 3600 && time() <= $rwm_start + 21600;
   ?>
   <article class="rwm-next">
    <span class="rwm-calendar is-orange" aria-hidden="true"><?= official_svg('calendar') ?></span>
    <div class="rwm-next-copy"><small>Jadwal berikutnya</small><strong><?= html_escape($rwm_date($rwm_next['patrol_date'])) ?></strong><span><?= official_svg('clock') ?>Pukul <?= html_escape($rwm_times[$rwm_next['shift']] ?? ($shifts[$rwm_next['shift']] ?? '')) ?></span></div>
    <div class="rwm-next-action">
     <?php if (!$rwm_next['check_in'] && $rwm_can_checkin): ?><form method="post"><?= ops_csrf() ?><input type="hidden" name="schedule_id" value="<?= (int) $rwm_next['id'] ?>"><input type="hidden" name="act" value="checkin"><button type="submit"><?= official_svg('check') ?>Check-in</button></form>
     <?php elseif ($rwm_next['check_in'] && !$rwm_next['check_out']): ?><form method="post"><?= ops_csrf() ?><input type="hidden" name="schedule_id" value="<?= (int) $rwm_next['id'] ?>"><input type="hidden" name="act" value="checkout"><button type="submit"><?= official_svg('check') ?>Check-out</button></form>
     <?php elseif ($rwm_next['check_out']): ?><span><?= official_svg('check') ?>Selesai</span>
     <?php else: ?><span><?= official_svg('check') ?>Jadwal Aktif</span><?php endif; ?>
    </div>
   </article>
   <?php else: ?>
   <div class="rwm-empty"><?= official_svg('calendar') ?><div><strong>Belum ada jadwal Anda</strong><span>Jadwal ronda berikutnya akan muncul di sini.</span></div></div>
   <?php endif; ?>
  </section>

  <section class="rwm-card rwm-week">
   <header class="rwm-heading"><span class="is-orange" aria-hidden="true"><?= official_svg('calendar') ?></span><div><h2>Jadwal 7 hari ke depan</h2><p>Rencana piket ronda lingkungan RT.</p></div></header>
   <div class="rwm-list">
   <?php foreach ($all as $s): $rwm_is_mine = isset($s['citizen_id']) && (int) $s['citizen_id'] === $rwm_citizen_id; ?>
    <article class="rwm-row<?= $rwm_is_mine ? ' is-mine' : '' ?>">
     <span class="rwm-calendar is-blue" aria-hidden="true"><?= official_svg('calendar') ?></span>
     <div><strong><?= html_escape($rwm_date($s['patrol_date'])) ?></strong><span><?= official_svg('clock') ?>Pukul <?= html_escape($rwm_times[$s['shift']] ?? ($shifts[$s['shift']] ?? '')) ?></span></div>
     <em><?= $rwm_is_mine ? 'Giliran Saya' : 'Anggota Lain' ?></em>
    </article>
   <?php endforeach; ?>
   <?php if (!$all): ?><div class="rwm-empty"><?= official_svg('calendar') ?><div><strong>Jadwal belum tersedia</strong><span>Pengurus belum menerbitkan jadwal tujuh hari ke depan.</span></div></div><?php endif; ?>
   </div>
  </section>
  <div class="rwm-landscape" aria-hidden="true"><i></i><i></i><i></i></div>
 </div>
</div><?php $this->load->view('citizen/red_deco'); ?></main>
