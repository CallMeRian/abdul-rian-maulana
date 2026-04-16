<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Panduan extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    $this->load->model('Notification_model');
  }


  public function index()
  {
    $data = [
      'title' => 'panduan',
      'active' => 'panduan'
    ];
    $this->load->view('admin/panduan/index', $data);
  }
}
