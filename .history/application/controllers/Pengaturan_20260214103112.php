<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengaturan extends CI_Controller
{
  $this->load->model('$Notification_model');
  public function index()
  {
    $data = [
      'title' => 'Pengaturan',
      'active' => 'Pengaturan'
    ];
    $this->load->view('admin/Pengaturan/index', $data);
  }
}
