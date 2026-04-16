<?php
class Log_model extends CI_Model
{

  public function insert($data)
  {
    return $this->db->insert('log_aktivitas', [
      'level'      => $data['level'],
      'module'     => $data['module'],
      'action'     => $data['action'],
      'message'    => $data['message'],
      'ref_id'     => $data['ref_id'] ?? null,
      'user_id' => $this->session->userdata('user_id') ?? 0,
      'ip_address' => $this->input->ip_address(),
      'created_at' => date('Y-m-d H:i:s')
    ]);
  }

  public function get_logs($filter = [])
  {
    $this->db->select('
    l.*,
    u.nama AS nama_user,
    u.username
  ');
    $this->db->from('log_aktivitas l');
    $this->db->join('users u', 'u.id = l.user_id', 'left');

    if (!empty($filter['module'])) {
      $this->db->where('l.module', $filter['module']);
    }

    if (!empty($filter['level'])) {
      $this->db->where('l.level', $filter['level']);
    }

    return $this->db
      ->order_by('l.created_at', 'DESC')
      ->get()
      ->result();
  }

  public function count_unread()
  {
    return $this->db
      ->where('is_read', 0)
      ->count_all_results('log_aktivitas');
  }


  public function get_laporan_pengembalian($filter = [])
  {
    $this->db->select('
    pg.tanggal_kembali,
    a.nama_alat,
    u.nama AS peminjam,
    p.nama AS petugas,
    pg.denda
  ');
    $this->db->from('pengembalian pg');
    $this->db->join('peminjaman pm', 'pm.id = pg.peminjaman_id');
    $this->db->join('alat a', 'a.id = pm.alat_id');
    $this->db->join('users u', 'u.id = pm.user_id');
    $this->db->join('users p', 'p.id = pg.petugas_id');

    if (!empty($filter['tanggal_awal'])) {
      $this->db->where('pg.tanggal_kembali >=', $filter['tanggal_awal']);
    }

    if (!empty($filter['tanggal_akhir'])) {
      $this->db->where('pg.tanggal_kembali <=', $filter['tanggal_akhir']);
    }

    return $this->db->order_by('pg.tanggal_kembali', 'DESC')
      ->get()
      ->result();
  }
}
