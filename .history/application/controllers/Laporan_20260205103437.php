<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pengembalian');
  }

  public function cetaklaporan()
  {
    $data['pengembalian'] = $this->Model_pengembalian->get_riwayat();
    $this->load->view('admin/pengembalian/cetaklaporan', $data);
  }

  public function laporan_pengembalian()
  {
    if ($this->session->userdata('role') !== 'petugas') {
      show_error('Akses ditolak', 403);
    }

    $data['pengembalian'] = $this->Model_pengembalian->get_riwayat();
    $this->load->view('petugas/laporan/pengembalian', $data);
  }
}
