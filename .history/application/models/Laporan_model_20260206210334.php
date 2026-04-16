<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan_model extends CI_Model
{
  public function get_pengembalian_petugas($petugas_id, $filter = [])
  {
    $this->db->select('
pg.tanggal_kembali,
a.nama_alat,
u.nama AS peminjam,
pg.kondisi,
pg.denda
');
    $this->db->from('pengembalian pg');
    $this->db->join('peminjaman pm', 'pm.id = pg.peminjaman_id');
    $this->db->join('alat a', 'a.id = pm.alat_id');
    $this->db->join('users u', 'u.id = pm.user_id');
    $this->db->where('pg.petugas_id', $petugas_id);

    if (!empty($filter['from'])) {
      $this->db->where('pg.tanggal_kembali >=', $filter['from']);
    }

    if (!empty($filter['to'])) {
      $this->db->where('pg.tanggal_kembali <=', $filter['to']);
    }

    return $this->db
      ->order_by('pg.tanggal_kembali', 'DESC')
      ->get()
      ->result();
  }
}
