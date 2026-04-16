<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
  public function count_menunggu()
  {
    return $this->db
      ->where('status', 'pending')
      ->count_all_results('peminjaman');
  }

  public function count_dikembalikan()
  {
    return $this->db
      ->where('status', 'returned')
      ->count_all_results('peminjaman');
  }

  public function count_terlambat()
  {
    return $this->db
      ->where('status', 'on_loan')
      ->where('tanggal_kembali <', date('Y-m-d'))
      ->count_all_results('peminjaman');
  }

  public function count_rusak()
  {
    return $this->db
      ->where('kondisi_akhir !=', 'baik')
      ->count_all_results('peminjaman');
  }

  // 🔹 Sedang dipinjam
  public function count_on_loan($user_id)
  {
    return $this->db
      ->where('user_id', $user_id)
      ->where('status', 'on_loan')
      ->count_all_results('peminjaman');
  }

  // 🔹 Menunggu persetujuan
  public function count_pending($user_id)
  {
    return $this->db
      ->where('user_id', $user_id)
      ->where('status', 'pending')
      ->count_all_results('peminjaman');
  }

  // 🔹 Terlambat
  public function count_late($user_id)
  {
    return $this->db
      ->where('user_id', $user_id)
      ->where('status', 'on_loan')
      ->where('tanggal_kembali <', date('Y-m-d'))
      ->count_all_results('peminjaman');
  }

  // 🔹 Riwayat selesai
  public function count_returned($user_id)
  {
    return $this->db
      ->where('user_id', $user_id)
      ->where('status', 'returned')
      ->count_all_results('peminjaman');
  }

  // 🔹 Total denda user
  public function sum_denda($user_id)
  {
    $row = $this->db
      ->select_sum('denda')
      ->where('user_id', $user_id)
      ->get('peminjaman')
      ->row();

    return (int) ($row->denda ?? 0);
  }

  public function get_riwayat_pengembalian($user_id, $limit = 5)
  {
    return $this->db
      ->select('p.tanggal_kembali_real, p.status, a.nama_alat')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->where('p.user_id', $user_id)
      ->where('p.status', 'returned')
      ->order_by('p.tanggal_kembali_real', 'DESC')
      ->limit($limit)
      ->get()
      ->result();
  }
}
