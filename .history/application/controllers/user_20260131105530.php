<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
  public function daftaralat()
  {

    var_dump($data['alat']);
    die;

    $this->load->model('Alat_model');

    $data['alat'] = $this->Alat_model->get_all();

    $data = [
      'title' => 'user ',
      'active' => 'user'
    ];
    $this->load->view('admin/user/daftaralat', $data);
  }
}
