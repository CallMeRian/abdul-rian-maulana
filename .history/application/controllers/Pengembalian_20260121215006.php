<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'kategori alat',
      'active' => 'alat'
    ];
    $this->load->view('admin/alat/index', $data);
  }
}
