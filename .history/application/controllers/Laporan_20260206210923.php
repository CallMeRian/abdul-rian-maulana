<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    if (!$this->session->userdata('login')) {
      redirect('auth/login');
    }

    if ($this->session->userdata('role') !== 'petugas') {
      show_error('Akses ditolak', 403);
    }

    // ✅ BUKAN Log_model
    $this->load->model('Laporan_model');
  }

  public function index()
  {
    $data = [
      'title'  => 'Laporan Pengembalian',
      'active' => 'laporan_petugas'
    ];

    $this->load->view('petugas/laporan/index', $data);
  }

  public function print()
  {
    $filter = [
      'from' => $this->input->get('from'),
      'to'   => $this->input->get('to'),
    ];

    $data['laporan'] = $this->Model_pengembalian
      ->get_laporan_pengembalian_petugas(
        $this->session->userdata('user_id'),
        [
          'from' => $this->input->get('from'),
          'to'   => $this->input->get('to'),
        ]
      );


    $data['title'] = 'Laporan Pengembalian';

    $this->load->view('petugas/laporan/print', $data);
  }
}
