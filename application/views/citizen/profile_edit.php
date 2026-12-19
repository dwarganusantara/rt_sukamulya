<?php
$title='Edit Informasi Pribadi | '.($settings['site_name']??'Sukamulya');
$citizen_dashboard=TRUE;
$this->load->view('site/header',compact('title','settings','menu','citizen_dashboard'));
$this->load->helper('official_icons');
$photoUrl=base_url(html_escape($profile_photo));
?>
<link rel="stylesheet" href="<?= base_url('assets/citizen-profile-edit-mobile.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-profile-edit-mobile.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/mobile-warm.css') ?>?v=<?= filemtime(FCPATH.'assets/mobile-warm.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/citizen-profile-edit-mockup.css') ?>?v=<?= filemtime(FCPATH.'assets/citizen-profile-edit-mockup.css') ?>">
<main class="pe-page pem-page" id="pem">
 <header class="mw-header mw-only pem-brand"><?php $this->load->view('site/mobile_brand_header',array('settings'=>$settings)); ?></header>
 <section class="pe-hero">
  <img class="pem-hero-art" src="<?= base_url('assets/mockup/information-hero-v2.webp') ?>" alt="" aria-hidden="true" width="2026" height="768">
  <div class="wrap pe-hero-inner">
   <nav class="pe-breadcrumb" aria-label="Breadcrumb"><a href="<?= site_url('warga') ?>"><?= official_svg('home') ?></a><span>›</span><a href="<?= site_url('warga') ?>">Beranda</a><span>›</span><a href="<?= site_url('warga/profil') ?>">Profil Saya</a><span>›</span><b>Edit Informasi Pribadi</b></nav>
   <a class="pem-back app-back" href="<?= site_url('warga/profil') ?>"><?= official_svg('back') ?>Kembali</a>
   <div class="pe-hero-copy"><h1>Edit <b>Informasi Pribadi</b></h1><p>Perbarui data pribadi Anda agar informasi selalu terbaru.</p></div>
  </div>
 </section>
 <div class="wrap pe-content">
  <nav class="pem-tabs" aria-label="Bagian edit profil">
   <a class="active" href="#pe-data"><?= official_svg('person') ?><span>Data Pribadi</span></a>
   <a href="#pe-photo-section"><?= official_svg('camera') ?><span>Foto Profil</span></a>
   <a href="#pe-account-info"><?= official_svg('alert') ?><span>Informasi Akun</span></a>
  </nav>
  <?php if($error): ?><div class="error pe-error" role="alert"><?= html_escape($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="pe-layout" id="profile-edit-form">
   <section class="pe-card pe-form-card" id="pe-data">
    <header class="pe-card-title"><span><?= official_svg('person') ?></span><div><h2>Data Pribadi</h2><p>Lengkapi informasi data diri Anda.</p></div></header>
    <div class="pe-grid">
     <label><strong>Nama Lengkap <em>*</em></strong><span class="pe-control"><i><?= official_svg('person') ?></i><input name="full_name" maxlength="140" autocomplete="name" value="<?= html_escape($citizen['full_name']??$citizen['display_name']??'') ?>" required></span></label>
     <label><strong>Nama Tampilan <em>*</em></strong><span class="pe-control"><i><?= official_svg('tag') ?></i><input name="display_name" maxlength="140" value="<?= html_escape($citizen['display_name']??'') ?>" required></span><small>Nama ini akan ditampilkan di sistem.</small></label>
     <label><strong>Jenis Kelamin <em>*</em></strong><span class="pe-control"><i><?= official_svg('person') ?></i><select name="gender" required><option value="female" <?= ($citizen['gender']??'female')==='female'?'selected':'' ?>>Wanita</option><option value="male" <?= ($citizen['gender']??'')==='male'?'selected':'' ?>>Pria</option></select></span><small>Menentukan avatar bawaan jika belum ada foto.</small></label>
     <label class="pem-username"><strong>Username</strong><span class="pe-control disabled"><i class="pem-at">@</i><input value="<?= html_escape($citizen['username']??'') ?>" disabled></span><small>Username tidak dapat diubah dari halaman ini.</small></label>
     <label><strong>Nomor HP</strong><span class="pe-control"><i><?= official_svg('phone') ?></i><input name="phone" maxlength="25" inputmode="tel" autocomplete="tel" value="<?= html_escape($citizen['phone']??'') ?>"></span><small>Gunakan nomor WhatsApp yang aktif.</small></label>
     <label><strong>Email</strong><span class="pe-control"><i><?= official_svg('mail') ?></i><input name="email" type="email" maxlength="190" autocomplete="email" value="<?= html_escape($citizen['email']??'') ?>"></span><small>Email bersifat opsional.</small></label>
     <label class="pe-wide"><strong>Alamat</strong><span class="pe-control pe-address"><i><?= official_svg('pin') ?></i><textarea name="address" maxlength="255" rows="2" autocomplete="street-address"><?= html_escape($citizen['address']??'') ?></textarea></span></label>
     <?php if (!empty($email_feature)): ?><label class="pe-wide pem-check"><strong>Notifikasi email</strong><span><input type="checkbox" name="notify_email" value="1" <?= !empty($citizen['notify_email']) ? 'checked' : '' ?>><i>Kirim notifikasi ke email saya.</i></span><small>Opsional. Berlaku bila email diisi dan fitur diaktifkan pengurus.</small></label><?php endif; ?>
     <?= $custom_fields_html ?? '' ?>
    </div>
    <div class="pe-actions"><button type="submit"><?= official_svg('save') ?><span>Simpan Perubahan</span></button><a href="<?= site_url('warga/profil') ?>"><?= official_svg('close') ?><span>Batal</span></a></div>
   </section>
   <aside class="pe-side">
    <section class="pe-card pe-photo-card" id="pe-photo-section"><header><span><?= official_svg('camera') ?></span><h2>Foto Profil</h2></header><label for="pe-photo"><span class="pe-avatar"><img id="pe-preview" src="<?= $photoUrl ?>" alt="Foto profil"><i><?= official_svg('camera') ?></i></span><b><?= official_svg('upload') ?>Klik untuk upload foto</b><small>JPG, PNG, WebP, GIF, BMP, AVIF (Maks. 2MB)</small></label><input id="pe-photo" type="file" name="profile_photo" accept="<?= image_accept() ?>"></section>
    <section class="pe-card pe-info-card" id="pe-account-info"><header><span><?= official_svg('alert') ?></span><h2>Informasi Akun</h2></header><ul><li><i class="green"><?= official_svg('person') ?></i><span>Akun ini digunakan untuk mengakses layanan dan informasi RT.</span></li><li><i class="orange"><?= official_svg('shield') ?></i><span>Pastikan data yang Anda masukkan sudah benar dan aman.</span></li><li><i class="blue"><?= official_svg('lock') ?></i><span>Data Anda hanya digunakan untuk keperluan layanan lingkungan.</span></li></ul></section>
   </aside>
   <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
  </form>
 </div>
</main>
<script>(function(){const wanted=new URLSearchParams(location.search).get('field'),target=wanted&&document.querySelector('#profile-edit-form [name="'+wanted.replace(/[^a-z_]/g,'')+'"]');if(target)target.focus();const input=document.getElementById('pe-photo'),preview=document.getElementById('pe-preview'),form=document.getElementById('profile-edit-form');input.addEventListener('change',function(){const file=this.files&&this.files[0];if(!file)return;if(file.size>2*1024*1024){alert('Ukuran foto maksimal 2 MB.');this.value='';return}const url=URL.createObjectURL(file);preview.src=url;preview.onload=()=>URL.revokeObjectURL(url)});form.addEventListener('submit',function(){const button=form.querySelector('button[type=submit]');button.disabled=true;button.querySelector('span').textContent='Menyimpan...'});document.querySelectorAll('.pem-tabs a').forEach(function(tab){tab.addEventListener('click',function(){document.querySelectorAll('.pem-tabs a').forEach(function(item){item.classList.remove('active')});this.classList.add('active')})})})();</script>
<?php $this->load->view('site/footer',compact('settings')); ?>
