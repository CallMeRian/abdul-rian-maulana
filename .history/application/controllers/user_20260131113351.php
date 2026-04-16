<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Alat_model');
    $this->load->model('User_model');
  }




  public function daftaralat()
  {
    $this->load->model('Alat_model');


    $data = [
      'title' => 'user ',
      'active' => 'user',
      'alat'   => $this->Alat_model->get_all(),
      'user'   => $this->User_model->get_all()
    ];
    $this->load->view('admin/user/daftaralat', $data);
  }

  public function create()
  {
    $data = [
      'title' => 'Tambah Peminjaman',
      'active' => 'peminjaman',
      'alat' => $this->Alat_model->get_all(),
      'user' => $this->User_model->get_all()
    ];
    $this->load->view('admin/user/create', $data);
  }
}
