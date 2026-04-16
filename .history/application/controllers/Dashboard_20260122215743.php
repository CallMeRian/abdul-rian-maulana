<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    if (!$this->session->userdata('login')) {
      redirect('auth/login');
    }
  }

  public function index()
  {
    // Admin view default
    if ($this->session->userdata('role') == 'admin') {
      $this->load->view('admin/dashboard');
    } elseif ($this->session->userdata('role') == 'petugas') {
      $this->load->view('dashboard/petugas');
    } else {
      $this->load->view('dashboard/peminjam');
    }
  }
}
