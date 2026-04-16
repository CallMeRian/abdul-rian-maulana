<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Loket extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('Peminjaman_model');
    $this->load->model('Notification_model');

    $this->load->library('session');

    // proteksi role PETUGAS
    if ($this->session->userdata('role') != 'petugas') {
      show_error('Akses khusus petugas loket');
    }
  }

  // ===============================
  // HALAMAN INPUT KODE
  // ===============================
  public function index()
  {
    $this->load->view('admin/loket/index');
  }

  // ===============================
  // CEK KODE PEMINJAMAN
  // ===============================
  public function cek()
  {
    $kode = $this->input->post('kode');

    $peminjaman = $this->Peminjaman_model->getByKode($kode);

    if (!$peminjaman) {
      $this->session->set_flashdata('danger', 'Kode tidak ditemukan');
      redirect('loket/index');
    }

    if ($peminjaman->status != 'approved') {
      $this->session->set_flashdata(
        'error',
        'Permintaan Belum Disetujui'
      );
      redirect('loket/index');
    }

    $data['peminjaman'] = $peminjaman;
    $this->load->view('admin/loket/index', $data);
  }

  // ===============================
  // PROSES PENGAMBILAN ALAT
  // ===============================
  public function proses($id)
  {
    $p = $this->Peminjaman_model->getById($id);

    if ($p->status != 'approved') {
      show_error('Status tidak valid');
    }

    // update status → ON LOAN
    $this->Peminjaman_model->update($id, [
      'status' => 'on_loan',
      'taken_at' => date('Y-m-d H:i:s'),
      'handled_by' => $this->session->userdata('user_id')
    ]);

    // kurangi stok
    $this->Peminjaman_model->kurangiStok(
      $p->alat_id,
      $p->jumlah
    );

    $this->session->set_flashdata('btn-confirm', '');
    redirect('loket');
  }

  public function proses_pengembalian($id, $tanggal_kembali)
  {
    $peminjaman = $this->getById($id);

    if (!$peminjaman || $peminjaman->status !== 'on_loan') {
      return false;
    }

    // hitung hari telat
    $jatuh_tempo = new DateTime($peminjaman->tanggal_kembali);
    $kembali = new DateTime($tanggal_kembali);

    $hari_telat = 0;
    if ($kembali > $jatuh_tempo) {
      $hari_telat = $jatuh_tempo->diff($kembali)->days;
    }

    // hitung denda
    $denda = 0;
    if ($hari_telat > 0) {
      $denda = $hari_telat * 5000;
    }

    // update peminjaman (INI KUNCI UTAMA)
    $this->db->where('id', $id)->update('peminjaman', [
      'status' => 'returned',
      'tanggal_kembali_real' => $tanggal_kembali,
      'denda' => $denda
    ]);

    // kembalikan stok alat
    $this->db->set('stok', 'stok + ' . (int) $peminjaman->jumlah, false)
      ->where('id', $peminjaman->alat_id)
      ->update('alat');

    return true;
  }

  public function proses_scan($kode)
  {
    $peminjaman = $this->db
      ->where('kode_peminjaman', $kode)
      ->get('peminjaman')
      ->row();

    if (!$peminjaman) {
      echo "Data tidak ditemukan";
      return;
    }

    // scan saat pengambilan
    if ($peminjaman->taken_at == null) {

      $this->db->where('id', $peminjaman->id);
      $this->db->update('peminjaman', [
        'taken_at' => date('Y-m-d H:i:s'),
        'handled_by' => $this->session->userdata('user_id')
      ]);

      echo "Alat berhasil diambil";
    }

    // scan saat pengembalian
    else if ($peminjaman->returned_at == null) {

      $this->db->where('id', $peminjaman->id);
      $this->db->update('peminjaman', [
        'returned_at' => date('Y-m-d H:i:s')
      ]);

      echo "Alat berhasil dikembalikan";
    } else {

      echo "Peminjaman sudah selesai";
    }
  }
}
