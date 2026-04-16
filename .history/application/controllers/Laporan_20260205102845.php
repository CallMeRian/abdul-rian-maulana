<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan extends CI_Controller
{

  public function cetaklaporan()
  {
    $data['pengembalian'] = $this->Pengembalian_model->get_all();
    $this->load->view('admin/pengembalian/cetaklaporan');
  }

  public function laporan_pengembalian()
  {
    if ($this->session->userdata('role') !== 'petugas') {
      show_error('Akses ditolak', 403);
    }

    $data['pengembalian'] = $this->Pengembalian_model->get_all();
    $this->load->view('petugas/laporan/pengembalian', $data);
  }
}
