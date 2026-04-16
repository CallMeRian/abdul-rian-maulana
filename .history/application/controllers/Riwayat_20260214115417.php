<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Riwayat extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Peminjaman_model');
    $this->load->model('Notification_model');

    $this->load->library('session');

    // proteksi login
    if (!$this->session->userdata('user_id')) {
      redirect('auth/login');
    }
  }

  public function index()
  {
    $user_id = $this->session->userdata('user_id');

    $data['title'] = 'Riwayat Peminjaman';
    $data['riwayat'] = $this->Peminjaman_model->getRiwayatByUser($user_id);

    $this->load->view('admin/user/riwayat', $data);
  }
}
