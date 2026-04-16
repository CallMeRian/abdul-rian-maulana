<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
  public function daftaralat()
  {
    $data = [
      'title' => 'user ',
      'active' => 'user'
    ];
    $this->load->view('admin/user/daftaralat', $data);
  }
}
