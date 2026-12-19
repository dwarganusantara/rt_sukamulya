<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/** Read-only aggregates; never return NIK, names, or other residents' requests. */
class Dashboard_summary_model extends CI_Model
{
 public function for_citizen($citizen_id)
 {
  $citizen_id=(int)$citizen_id;
  if($citizen_id<1)throw new InvalidArgumentException('Akun warga diperlukan.');
  $out=array('residents'=>NULL,'heads'=>NULL,'male'=>NULL,'female'=>NULL,'processing'=>NULL,'dues_paid'=>NULL,'dues_unpaid'=>NULL);
  if($this->feature_gate->link_ok('warga/keluarga','warga') && $this->db->table_exists('kk_members')){
   $active=$this->db->field_exists('status','kk_members')?" WHERE status='aktif'":'';
   $out['residents']=(int)$this->db->query('SELECT COUNT(*) AS total FROM kk_members'.$active)->row()->total;
   $out['male']=0;
   $out['female']=0;
   $this->db->select('fields_json')->from('kk_members');
   if($active)$this->db->where('status','aktif');
   foreach($this->db->get()->result_array() as $member){
    $fields=json_decode((string)($member['fields_json']??''),TRUE);
    $gender=strtoupper(trim((string)(is_array($fields)?($fields['jenis_kelamin']??''):'')));
    if(in_array($gender,array('L','LAKI-LAKI','LAKI LAKI','MALE'),TRUE))$out['male']++;
    if(in_array($gender,array('P','PEREMPUAN','FEMALE'),TRUE))$out['female']++;
   }
   // Verified master members only; moved/deceased heads are excluded.
   $condition=$active?" AND ":" WHERE ";
   $out['heads']=(int)$this->db->query("SELECT COUNT(DISTINCT family_id) AS total FROM kk_members".$active.$condition."JSON_UNQUOTE(JSON_EXTRACT(CASE WHEN JSON_VALID(fields_json) THEN fields_json ELSE '{}' END, '$.hubungan_keluarga'))='Kepala Keluarga'")->row()->total;
  }
  if($this->feature_gate->link_ok('warga/riwayat','warga')){
   $out['processing']=(int)$this->db->where('citizen_id',$citizen_id)->where_in('status',array('diajukan','diproses'))->count_all_results('service_requests');
  }
  if($this->feature_gate->link_ok('warga/iuran','warga') && $this->db->table_exists('dues')){
   $period=date('Y-m');
   $out['dues_paid']=(int)$this->db->where('period',$period)->where('amount_due <= amount_paid',NULL,FALSE)->count_all_results('dues');
   $out['dues_unpaid']=(int)$this->db->where('period',$period)->where('amount_due > amount_paid',NULL,FALSE)->count_all_results('dues');
  }
  return $out;
 }
}
