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
    $this->load->model('User_modal');

    $data = [
      'title'  => 'Dashboard Admin',
      'active' => 'dashboard',
      'total_user' => $this->User_modal->total_user()
    ];

    $this->load->view('admin/dashboard/index', $data);
  }
}
