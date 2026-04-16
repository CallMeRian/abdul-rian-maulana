<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();

    // cek login
    if (!$this->session->userdata('login')) {
      redirect('auth/login');
    }
  }


  public function index()
  {
    $this->load->helper('date');
    $this->load->model('User_model');
    $this->load->model('Peminjaman_model');
    $this->load->model('Log_model');
    $this->load->model('Dashboard_model');


    $data = [
      'title'                    => 'Dashboard Admin',
      'active'                   => 'dashboard',
      'total_user'               => $this->User_model->total_user(),
      'peminjaman_hari_ini'      => $this->Peminjaman_model->total_peminjaman_hari_ini(),
      'total_denda'         => $this->Peminjaman_model->total_denda(),
      'latest_peminjaman' => $this->Peminjaman_model->getLatest(5),
      'log_aktivitas' => $this->Log_model->getLatest(5),
      'totalMenunggu'     => $this->Dashboard_model->count_menunggu(),
      'totalDikembalikan' => $this->Dashboard_model->count_dikembalikan(),
      'totalTerlambat'    => $this->Dashboard_model->count_terlambat(),
      'totalRusak'        => $this->Dashboard_model->count_rusak()
    ];

    $this->load->view('admin/dashboard/index', $data);
  }
}
