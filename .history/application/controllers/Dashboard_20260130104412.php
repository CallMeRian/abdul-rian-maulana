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

    // optional: cek role admin
    if ($this->session->userdata('role') !== 'admin') {
      redirect('auth/login');
    }
    echo '<pre>';
    print_r($this->session->userdata());
    die;
  }


  public function index()
  {
    $data = [
      'title'  => 'Dashboard Admin',
      'active' => 'dashboard'
    ];

    $this->load->view('admin/dashboard/index', $data);
  }
}
