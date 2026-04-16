<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pengembalian extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('M_pengembalian');
    $this->load->helper('url');
  }

  // READ
  public function index()
  {
    $data['peminjaman'] = $this->M_pengembalian->getPeminjamanAktif();
    $this->load->view('admin/pengembalian/index', $data);
  }

  // UPDATE (Form + Proses)
  public function kembalikan($id)
  {
    if ($this->input->post()) {

      $result = $this->M_pengembalian
        ->prosesPengembalian(
          $id,
          $this->input->post('tanggal_kembali')
        );

      if (!$result) {
        show_error('Data tidak valid / sudah dikembalikan');
      }

      redirect('pengembalian');
    }

    $data['peminjaman'] = $this->M_pengembalian->getById($id);
    $this->load->view('admin/pengembalian/kembalikan', $data);
  }
}
