<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Peminjaman_model extends CI_Model
{
  protected $table = 'peminjaman';

  // status menunggu
  public function countMenunggu()
  {
    return $this->db->where('status', 'pending')->count_all_results('peminjaman');
  }

  // sedang dipinjam
  public function countAktif()
  {
    return $this->db->where('status', 'on_loan')->count_all_results('peminjaman');
  }

  // selesai
  public function countSelesai()
  {
    return $this->db->where('status', 'returned')->count_all_results('peminjaman');
  }

  // terlambat (dipinjam & lewat tanggal kembali)
  public function countTerlambat()
  {
    return $this->db
      ->where('status', 'dipinjam')
      ->where('tanggal_kembali <', date('Y-m-d'))
      ->count_all_results('peminjaman');
  }


  public function total_denda()
  {
    $this->db->select_sum('denda');
    $query = $this->db->get($this->table)->row();

    return $query->denda ?? 0;
  }

  public function getLatest($limit = 5)
  {
    return $this->db
      ->select('p.*, u.nama')
      ->from('peminjaman p')
      ->join('users u', 'u.id = p.user_id')
      ->order_by('p.created_at', 'DESC')
      ->limit($limit)
      ->get()
      ->result();
  }
  // public function getAll()
  // {
  //   $this->db->select('peminjaman.*, users.nama, alat.nama_alat');
  //   $this->db->from('peminjaman');
  //   $this->db->join('users', 'users.id = peminjaman.user_id');
  //   $this->db->join('alat', 'alat.id = peminjaman.alat_id');
  //   return $this->db->get()->result();
  // }

  public function total_peminjaman_hari_ini()
  {
    $today = date('Y-m-d');

    return $this->db
      ->where('DATE(tanggal_pinjam)', $today)
      ->count_all_results($this->table);
  }

  public function getAll()
  {
    $this->db->select('
        peminjaman.*,
        users.nama AS nama_peminjam,
        alat.nama_alat,
        alat.kode_alat,
        alat.gambar
    ');
    $this->db->from('peminjaman');
    $this->db->join('users', 'users.id = peminjaman.user_id');
    $this->db->join('alat', 'alat.id = peminjaman.alat_id');
    return $this->db->get()->result();
  }

  public function getRiwayatByUser($user_id)
  {
    return $this->db
      ->select('
      p.*,
      a.nama_alat,
      a.kode_alat,
      IFNULL(SUM(d.nominal), 0) AS total_denda
    ')
      ->from('peminjaman p')
      ->join('alat a', 'a.id = p.alat_id')
      ->join('denda d', 'd.peminjaman_id = p.id', 'left')
      ->where('p.user_id', $user_id)
      ->group_by('p.id')
      ->order_by('p.created_at', 'DESC')
      ->get()
      ->result();
  }



  public function getById($id)
  {
    $this->db->select('peminjaman.*, alat.stok, alat.id as alat_id');
    $this->db->from('peminjaman');
    $this->db->join('alat', 'alat.id = peminjaman.alat_id');
    $this->db->where('peminjaman.id', $id);
    return $this->db->get()->row();
  }


  // public function getByUser($user_id)
  // {
  //   return $this->db
  //     ->where('user_id', $user_id)
  //     ->order_by('tanggal_pinjam', 'DESC')
  //     ->get('peminjaman')
  //     ->result();
  // }
  public function getByUser($user_id)
  {
    return $this->db
      ->select('
      peminjaman.*,
      users.nama AS nama_peminjam,
      alat.nama_alat,
      alat.gambar
    ')
      ->from('peminjaman')
      ->join('users', 'users.id = peminjaman.user_id')
      ->join('alat', 'alat.id = peminjaman.alat_id')
      ->where('peminjaman.user_id', $user_id)
      ->order_by('peminjaman.tanggal_pinjam', 'DESC')
      ->get()
      ->result();
  }

  public function get_by_id($id)
  {

    return $this->db
      ->where('id', $id)
      ->get('peminjaman')
      ->row();
  }




  public function insert($data)
  {
    return $this->db->insert('peminjaman', $data);
  }

  public function update($id, $data)
  {
    return $this->db
      ->where('id', $id)
      ->update('peminjaman', $data);
  }

  public function delete($id)
  {
    return $this->db->delete('peminjaman', ['id' => $id]);
  }

  // ===============================
  // AMBIL DATA BERDASARKAN KODE
  // ===============================
  public function getByKode($kode)
  {
    $this->db->select('
      peminjaman.*,
      users.nama AS nama_peminjam,
      alat.nama_alat,
      alat.stok,
      alat.gambar
    ');
    $this->db->from('peminjaman');
    $this->db->join('users', 'users.id = peminjaman.user_id');
    $this->db->join('alat', 'alat.id = peminjaman.alat_id');
    $this->db->where('peminjaman.kode_peminjaman', $kode);
    return $this->db->get()->row();
  }

  // ===============================
  // KURANGI STOK ALAT
  // ===============================
  public function kurangiStok($alat_id, $jumlah)
  {
    return $this->db
      ->set('stok', 'stok - ' . (int)$jumlah, FALSE)
      ->where('id', $alat_id)
      ->update('alat');
  }

  public function tambahStok($alat_id, $jumlah)
  {
    return $this->db
      ->set('stok', 'stok + ' . (int)$jumlah, false)
      ->where('id', $alat_id)
      ->update('alat');
  }

  public function detail($id)
  {
    $this->db->select('
        p.id,
        p.kode_peminjaman,
        p.jumlah,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.tanggal_kembali_real,
        p.status,
        p.approved_at,
        u.nama as nama_peminjam,
        u.email,
        a.nama_alat,
        a.kode as kode_alat,
        a.stok
    ');

    $this->db->from('peminjaman p');
    $this->db->join('users u', 'u.id = p.user_id');
    $this->db->join('alat a', 'a.id = p.alat_id');
    $this->db->where('p.id', $id);

    return $this->db->get()->row();
  }
}
