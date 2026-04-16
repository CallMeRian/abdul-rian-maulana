<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Aktivitas extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'aktivitas ',
      'active' => 'aktivitas'
    ];
    $this->load->view('admin/aktivitas/index', $data);
  }
}
