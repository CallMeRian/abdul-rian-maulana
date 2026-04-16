<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Panduan extends CI_Controller
{

$this->load->model()

  public function index()
  {
    $data = [
      'title' => 'panduan',
      'active' => 'panduan'
    ];
    $this->load->view('admin/panduan/index', $data);
  }
}
