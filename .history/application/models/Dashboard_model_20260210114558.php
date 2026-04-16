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
}
