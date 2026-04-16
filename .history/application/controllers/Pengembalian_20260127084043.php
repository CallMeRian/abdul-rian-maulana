<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'pengembalian',
      'active' => 'pengembalian'
    ];
    $this->load->view('admin/pengembalian/index', $data);
  }
}
