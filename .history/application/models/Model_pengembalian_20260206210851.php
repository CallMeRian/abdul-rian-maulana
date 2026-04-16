<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_pengembalian extends CI_Model
{
  // Ambil peminjaman yang bisa dikembalikan
  public function getPeminjamanAktif()
  {
    return $this->db
      ->select('p.*, a.nama_alat, a.kode_alat, u.nama AS nama_peminjam')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->join('users u', 'u.id = p.user_id')
      ->where_in('p.status', ['pending', 'approved', 'on_loan', 'returned'])
      ->get()
      ->result();
  }


  // Detail peminjaman
  public function getById($id)
  {
    return $this->db
      ->select('p.*, a.nama_alat, a.kode_alat, a.harga, u.nama AS nama_peminjam')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->join('users u', 'u.id = p.user_id')
      ->where('p.id', $id)
      ->get()
      ->row();
  }

  // Proses pengembalian
  public function proses_pengembalian($id, $tanggal_kembali)
  {
    $peminjaman = $this->getById($id);

    if (!$peminjaman || $peminjaman->status !== 'disetujui') {
      return false;
    }

    // update peminjaman
    $this->db->where('id', $id)->update('peminjaman', [
      'status' => 'dikembalikan',
      'tanggal_kembali_real' => $tanggal_kembali
    ]);

    // tambah stok alat
    $this->db->set('stok', 'stok + ' . $peminjaman->jumlah, false)
      ->where('id', $peminjaman->alat_id)
      ->update('alat');

    return true;
  }

  // Ambil riwayat pengembalian
  public function get_riwayat()
  {
    return $this->db
      ->select('peminjaman.*, alat.nama_alat, users.nama AS nama_peminjam')
      ->from('peminjaman')
      ->join('alat', 'alat.id = peminjaman.alat_id')
      ->join('users', 'users.id = peminjaman.user_id')
      ->where('peminjaman.status', 'dikembalikan')
      ->order_by('peminjaman.tanggal_kembali', 'DESC')
      ->get()
      ->result();
  }

  // Ambil data untuk timeline pengembalian
  public function get_for_timeline()
  {
    return $this->db
      ->select('peminjaman.*, alat.nama_alat, alat.kode_alat, users.nama AS nama_peminjam')
      ->from('peminjaman')
      ->join('alat', 'alat.id = peminjaman.alat_id')
      ->join('users', 'users.id = peminjaman.user_id')
      ->where('peminjaman.status', 'returned')
      ->order_by('peminjaman.created_at', 'DESC')
      ->get()
      ->result();
  }

  // Hitung total denda
  public function getTotalDenda($peminjaman_id)
  {
    $row = $this->db
      ->select_sum('nominal')
      ->where('peminjaman_id', $peminjaman_id)
      ->get('denda')
      ->row();

    return (int) ($row->nominal ?? 0);
  }

  public function get_laporan_pengembalian_petugas($petugas_id, $filter = [])
  {
    $this->db->select('
    pm.tanggal_kembali_real AS tanggal_kembali,
    a.nama_alat,
    u.nama AS peminjam,
    pet.nama AS petugas,
    IFNULL(SUM(d.nominal), 0) AS denda
  ');
    $this->db->from('peminjaman pm');
    $this->db->join('alat a', 'a.id = pm.alat_id');
    $this->db->join('users u', 'u.id = pm.user_id');
    $this->db->join('users pet', 'pet.id = pm.petugas_id', 'left');
    $this->db->join('denda d', 'd.peminjaman_id = pm.id', 'left');

    $this->db->where('pm.status', 'returned');
    $this->db->where('pm.petugas_id', $petugas_id);

    if (!empty($filter['from'])) {
      $this->db->where('pm.tanggal_kembali_real >=', $filter['from']);
    }

    if (!empty($filter['to'])) {
      $this->db->where('pm.tanggal_kembali_real <=', $filter['to']);
    }

    $this->db->group_by('pm.id');
    $this->db->order_by('pm.tanggal_kembali_real', 'DESC');

    return $this->db->get()->result();
  }
}
