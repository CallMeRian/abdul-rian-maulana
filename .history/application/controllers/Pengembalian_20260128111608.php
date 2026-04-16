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
    $data['peminjaman'] = $this->Model_pengembalian->getById($id);

    if (!$data['peminjaman']) {
      $this->session->set_flashdata('danger', 'Data tidak ditemukan');
      redirect('pengembalian');
    }

    // TAMPILKAN FORM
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

    // === SIMPAN DENDA ===
    $jenis = ['telat', 'rusak', 'hilang'];

    foreach ($jenis as $j) {
      $nominal = (int) $this->input->post('denda_' . $j);

      if ($nominal > 0) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => $j,
          'nominal' => $nominal,
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // === UPDATE PEMINJAMAN ===
    $this->Model_pengembalian->proses_pengembalian(
      $id,
      date('Y-m-d')
    );

    $this->session->set_flashdata(
      'success',
      ''
    );
    $this->session->set_flashdata('requestComfirmPengembalian', 'Pengembalian berhasil disimpan');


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
