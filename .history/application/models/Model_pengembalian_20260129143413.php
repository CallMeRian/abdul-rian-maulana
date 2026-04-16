<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_pengembalian extends CI_Model
{
  // ambil peminjaman yang bisa dikembalikan
  public function getPeminjamanAktif()
  {
    return $this->db->select('p.*, a.nama_alat, a.kode_alat')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->where('p.status', 'disetujui')
      ->get()->result();
  }

  // detail peminjaman
  public function getById($id)
  {
    return $this->db
      ->select('p.*, a.nama_alat, a.kode_alat, a.harga')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->where('p.id', $id)
      ->get()
      ->row();
  }

  public function getPengembalian()
  {
    return $this->db
      ->select('p.*, a.nama_alat, a.kode_alat')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->where('p.status', 'dikembalikan')
      ->order_by('p.tanggal_kembali_real', 'DESC')
      ->get()
      ->result();
  }


  // PROSES PENGEMBALIAN
  public function proses_pengembalian($id, $tanggal_kembali)
  {
    $peminjaman = $this->getById($id);

    // proteksi: tidak boleh dobel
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

  public function get_riwayat()
  {
    return $this->db
      ->select('peminjaman.*, alat.nama_alat, users.nama')
      ->from('peminjaman')
      ->join('alat', 'alat.id = peminjaman.alat_id')
      ->join('users', 'users.id = peminjaman.user_id')
      ->where('peminjaman.status', 'dikembalikan')
      ->order_by('peminjaman.tanggal_kembali', 'DESC')
      ->get()
      ->result();
  }

  public function get_for_timeline()
  {
    return $this->db
      ->select('
      peminjaman.*,
      alat.nama_alat,
      alat.kode_alat,
      users.nama AS nama_peminjam
    ')
      ->from('peminjaman')
      ->join('alat', 'alat.id = peminjaman.alat_id')
      ->join('users', 'users.id = peminjaman.user_id')
      ->where('peminjaman.status', 'dikembalikan')
      ->order_by('peminjaman.created_at', 'DESC')
      ->get()
      ->result();
  }

  public function getTotalDenda($peminjaman_id)
  {
    $row = $this->db
      ->select_sum('nominal')
      ->where('peminjaman_id', $peminjaman_id)
      ->get('denda')
      ->row();

    return (int) ($row->nominal ?? 0);
  }
}
