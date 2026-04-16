<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengaturan extends CI_Controller
{
  public function index()
  {
    $this->load->model('Notification_model')l
    $data = [
      'title' => 'Pengaturan',
      'active' => 'Pengaturan'
    ];
    $this->load->view('admin/Pengaturan/index', $data);
  }
}
