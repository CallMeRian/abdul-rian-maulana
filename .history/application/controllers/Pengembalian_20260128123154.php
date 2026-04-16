<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pengembalian');
  }

  public function index()
  {
    $peminjaman = $this->Model_pengembalian->getPeminjamanAktif();

    foreach ($peminjaman as $p) {
      $p->total_denda = $this->Model_pengembalian->getTotalDenda($p->id);
    }

    $timeline = $this->Model_pengembalian->get_for_timeline();
    foreach ($timeline as $t) {
      $t->total_denda = $this->Model_pengembalian->getTotalDenda($t->id);
    }

    $data = [
      'title' => 'Pengembalian Alat',
      'active' => 'pengembalian',
      'peminjaman' => $peminjaman,
      'timeline' => $timeline
    ];

    $this->load->view('admin/pengembalian/index', $data);
  }



  // UPDATE
  public function kembalikan($id)
  {
    $peminjaman = $this->Model_pengembalian->getById($id);

    if (!$peminjaman) {
      $this->session->set_flashdata('danger', 'Data tidak ditemukan');
      redirect('pengembalian');
    }

    // =========================
    // HITUNG DENDA TELAT (ESTIMASI)
    // =========================
    $estimasi_telat = 0;

    $deadline = new DateTime($peminjaman->tanggal_kembali);
    $today    = new DateTime(date('Y-m-d'));

    if ($today > $deadline) {
      $hari_telat   = $deadline->diff($today)->days;
      $estimasi_telat = $hari_telat * 5000;
    }

    // =========================
    // KIRIM KE VIEW
    // =========================
    $data = [
      'peminjaman'     => $peminjaman,
      'estimasi_telat' => $estimasi_telat
    ];

    $this->load->view('admin/pengembalian/form_kembalikan', $data);
  }



  public function riwayat()
  {
    $data['title'] = 'Riwayat Pengembalian';
    $data['active'] = 'Riwayat';

    $data['riwayat'] = $this->Model_pengembalian->get_riwayat();

    $this->load->view('admin/layout/header', $data);
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/pengembalian/riwayat', $data);
    $this->load->view('admin/layout/footer');
  }

  public function simpan_kembalian()
  {
    $id = $this->input->post('peminjaman_id');

    // ===============================
    // 1️⃣ DENDA TELAT (AUTO)
    // ===============================
    $p = $this->Model_pengembalian->getById($id);

    $deadline = new DateTime($p->tanggal_kembali);
    $real     = new DateTime(date('Y-m-d'));

    if ($real > $deadline) {

      $hari_telat = $deadline->diff($real)->days;
      $nominal    = $hari_telat * 5000;

      $cek = $this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'telat'
      ])->row();

      if (!$cek) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'telat',
          'nominal' => $nominal,
          'keterangan' => $hari_telat . ' hari telat',
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ===============================
    // 2️⃣ DENDA MANUAL (RUSAK & HILANG)  👈 INI DIA
    // ===============================
    // mapping level rusak
    $rusak_level = $this->input->post('rusak_level');

    $map_rusak = [
      'ringan' => 20000,
      'sedang' => 50000,
      'berat'  => 100000
    ];

    if (isset($map_rusak[$rusak_level])) {
      $this->db->insert('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'rusak',
        'nominal' => $map_rusak[$rusak_level],
        'keterangan' => 'Rusak ' . ucfirst($rusak_level),
        'created_at' => date('Y-m-d H:i:s')
      ]);
    }

    $denda_hilang = (int) $this->input->post('denda_hilang');

    if ($denda_hilang > 0) {
      $this->db->insert('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'hilang',
        'nominal' => $denda_hilang,
        'keterangan' => 'Barang hilang',
        'created_at' => date('Y-m-d H:i:s')
      ]);
    }



    // ===============================
    // 3️⃣ UPDATE STATUS & STOK
    // ===============================
    $this->Model_pengembalian->proses_pengembalian(
      $id,
      date('Y-m-d')
    );

    $this->session->set_flashdata(
      'requestComfirmPengembalian',
      'Pengembalian berhasil disimpan'
    );

    redirect('pengembalian');
  }



  public function proses_pengembalian($id, $tanggal)
  {
    return $this->db
      ->where('id', $id)
      ->update('peminjaman', [
        'status' => 'dikembalikan',
        'tanggal_kembali_real' => $tanggal
      ]);
  }
}
