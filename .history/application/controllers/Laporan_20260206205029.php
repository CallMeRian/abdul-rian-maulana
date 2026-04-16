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

    $this->load->model('Log_model');
  }

  public function index()
  {
    $data = [
      'title'  => 'Cetak Laporan',
      'active' => 'laporan_petugas'
    ];

    $this->load->view('petugas/laporan/index', $data);
  }

  public function print()
  {
    // 🔐 BATASI DATA UNTUK PETUGAS
    $filter = [
      'module' => ['peminjaman', 'pengembalian'],
      'from'   => $this->input->get('from'),
      'to'     => $this->input->get('to'),
    ];

    $data['logs'] = $this->Log_model->get_logs_petugas($filter);
    $data['title'] = 'Laporan Petugas';

    $this->load->view('petugas/laporan/print', $data);
  }
}
