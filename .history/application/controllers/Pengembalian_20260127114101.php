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
    // === TIMELINE ===
    $timeline = $this->Model_pengembalian->get_for_timeline();
    foreach ($timeline as $t) {
      $t->total_denda = $this->Model_pengembalian->getTotalDenda($t->id);
    }

    // === TABEL ===
    $peminjaman = $this->Model_pengembalian->getPeminjamanAktif();
    foreach ($peminjaman as $p) {
      $p->total_denda = $this->Model_pengembalian->getTotalDenda($p->id);
    }

    $data = [
      'title' => 'Pengembalian Alat',
      'active' => 'pengembalian',
      'timeline' => $timeline,
      'peminjaman' => $peminjaman
    ];

    $this->load->view('admin/pengembalian/index', $data);
  }


  // UPDATE
  public function kembalikan($id)
  {
    $proses = $this->Model_pengembalian->proses_pengembalian(
      $id,
      date('Y-m-d')
    );

    if (!$proses) {
      $this->session->set_flashdata(
        'danger',
        'Data tidak valid atau sudah dikembalikan'
      );
      redirect('pengembalian');
      return;
    }

    $this->session->set_flashdata(
      'success',
      'Alat berhasil dikembalikan'
    );
    redirect('pengembalian');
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
}
