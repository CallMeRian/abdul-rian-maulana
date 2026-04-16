<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan extends CI_Controller
{

  public function cetaklaporan()
  {
    $this->load->view('admin/pengembalian/cetaklaporan');
  }
}
