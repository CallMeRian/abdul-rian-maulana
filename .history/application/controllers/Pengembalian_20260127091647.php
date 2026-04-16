<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pengembalian');
  }

  // READ
  public function index()
  {
    $data = [
      'title' => 'Pengembalian Alat',
      'active' => 'pengembalian',
      'peminjaman' => $this->Model_pengembalian->getPeminjamanAktif()
    ];

    $this->load->view('admin/pengembalian/index', $data);
  }

  // UPDATE
  public function kembalikan($id = null)
  {
    if (!$id) {
      show_404();
    }

    if ($this->input->post()) {
      $this->Model_pengembalian->prosesPengembalian(
        $id,
        $this->input->post('tanggal_kembali')
      );
      redirect('pengembalian');
    }

    $data['peminjaman'] = $this->Model_pengembalian->getById($id);
    $this->load->view('admin/pengembalian/kembalikan', $data);
  }
}
