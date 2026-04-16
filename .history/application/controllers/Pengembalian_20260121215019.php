<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'pengebalian',
      'active' => 'pengebalian'
    ];
    $this->load->view('admin/pengebalian/index', $data);
  }
}
