<?php
/*
 * Header merek mobile tema krem-oranye (logo, "RT Digital", pil RT, subjudul, lonceng, profil).
 * Dipakai beranda mobile (site/home_mobile) dan halaman publik bertema krem (mis. Pengumuman).
 * Pemanggil membungkusnya dalam <header class="mw-header">. Gaya: assets/mobile-warm.css.
 * Variabel: $settings; opsional $mw_title (judul, default "RT Digital"); opsional $mw_new (bool, titik merah lonceng) — default: ada pengumuman terbit 7 hari terakhir.
 */
$this->load->helper('official_icons');
if(!isset($this->feature_gate))$this->load->library('Feature_gate');
$mw_logged=(bool)$this->session->userdata('citizen_id');
// Gunakan logo default proyek; desain halaman tidak boleh mengganti identitas logo.
$mw_logo='assets/mockup/logo.webp';
// Warga login: tampilkan foto profil (sama seperti Beranda warga), bukan ikon orang.
$mw_avatar='';
if($mw_logged){
 $mw_cid=(int)$this->session->userdata('citizen_id');
 $mw_photos=glob(FCPATH.'uploads/profiles/citizen_'.$mw_cid.'_*')?:array();usort($mw_photos,function($a,$b){return filemtime($b)<=>filemtime($a);});
 if($mw_photos)$mw_avatar='uploads/profiles/'.basename($mw_photos[0]);
 else{$mw_g=$this->db->select('gender')->get_where('citizens',array('id'=>$mw_cid))->row_array();$mw_avatar=(($mw_g['gender']??'female')==='male')?'assets/mockup/citizen-avatar-male.webp':'assets/mockup/citizen-avatar-female.webp';}
}
$mw_area=trim((string)($settings['brand_subtitle']??'Suka Mulya IV'));
$mw_bell=$this->feature_gate->link_ok('pengumuman','warga');
// Warga login: angka pada lonceng = pesan pengurus belum dibaca + tagihan iuran belum lunas (sama dengan Beranda warga).
$mw_count=0;$mw_target='pengumuman';
if($mw_logged){
 $mw_chat=0;
 if($this->feature_gate->link_ok('warga/chat','warga')&&$this->db->table_exists('chat_messages')){$mw_conv=$this->db->select('id')->get_where('chat_conversations',array('citizen_id'=>$mw_cid))->row_array();if($mw_conv)$mw_chat=$this->db->where('conversation_id',(int)$mw_conv['id'])->where('sender_type','admin')->where('is_read',0)->count_all_results('chat_messages');}
 $mw_dues=$this->feature_gate->link_ok('warga/iuran','warga')?$this->db->where('citizen_id',$mw_cid)->where('amount_due > amount_paid',NULL,FALSE)->count_all_results('dues'):0;
 $mw_count=(int)$mw_chat+(int)$mw_dues;
 if($mw_count)$mw_target=$mw_chat?'warga/chat':'warga/iuran';
}if(!isset($mw_new))$mw_new=$mw_bell&&$this->db->where(array('type'=>'pengumuman','status'=>'published'))->where('created_at >=',date('Y-m-d H:i:s',strtotime('-7 days')))->count_all_results('posts')>0;
?>
<img class="mw-leaves" src="<?= base_url('assets/mockup/home-mobile-leaves.webp') ?>" alt="" aria-hidden="true">
<div class="mw-top">
 <div class="mw-brand"><a class="mw-logo" href="<?= site_url($mw_logged?'warga':'') ?>" aria-label="Beranda"><img src="<?= base_url(html_escape($mw_logo)) ?>" alt="Logo lingkungan"></a><div class="mw-brand-tx"><strong class="mw-app"><?= html_escape($mw_title ?? 'RT Digital') ?></strong><b class="mw-pill"><?= html_escape($settings['brand_label']??'RT 009/008') ?></b><span><?= html_escape($mw_area) ?></span></div></div>
 <div class="mw-actions"><?php if($mw_bell||$mw_count): ?><a href="<?= site_url($mw_count?$mw_target:'pengumuman') ?>" aria-label="<?= $mw_count?$mw_count.' pemberitahuan baru':($mw_new?'Ada pengumuman baru. Lihat pengumuman':'Lihat pengumuman') ?>"><?= official_svg('bell') ?><?php if($mw_count): ?><i class="mw-count" aria-hidden="true"><?= $mw_count>99?'99+':$mw_count ?></i><?php elseif($mw_new): ?><i class="mw-dot" aria-hidden="true"></i><?php endif; ?></a><?php endif; ?><a<?= $mw_avatar?' class="mw-avatar"':'' ?> href="<?= site_url($mw_logged?'warga/profil':'warga/login') ?>" aria-label="<?= $mw_logged?'Profil saya':'Masuk warga' ?>"><?php if($mw_avatar): ?><img src="<?= base_url(html_escape($mw_avatar)) ?>" alt=""><?php else: ?><?= official_svg('person') ?><?php endif; ?></a></div>
</div>
