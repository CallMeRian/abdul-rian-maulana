<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
  public function index()
  {
    $data = [
      'title'  => 'Dashboard Admin',
      'active' => 'dashboard'
    ];

    $this->load->view('layout/header', $data);
    $this->load->view('layout/sidebar', $data);
    $this->load->view('admin/dashboard/index', $data);
    $this->load->view('layout/footer');
  }
}
