<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
  public function pengembalian()
  {
    if ($this->session->userdata('role') !== 'petugas') {
      show_error('Akses ditolak', 403);
    }

    $data['laporan'] = $this->Pengembalian_model->get_all();
    $this->load->view('petugas/laporan/pengembalian', $data);
  }

  public function print_pengembalian()
  {
    if ($this->session->userdata('role') !== 'petugas') {
      show_error('Akses ditolak', 403);
    }

    $data['laporan'] = $this->Pengembalian_model->get_all();
    $this->load->view('petugas/laporan/print_pengembalian', $data);
  }
}
