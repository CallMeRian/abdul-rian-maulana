<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
  public function print()
  {
    $this->load->view('admin/peminjaman/print', $data);
  }
}
