<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'kategori',
      'active' => 'kategori'
    ];
    $this->load->view('admin/kategori/index', $data);
  }

  public function create()
  {
    $data = [
      'title' => 'Tambah Kategori',
      'active' => 'kategori'
    ];
    $this->load->view('admin/kategori/create', $data);
  }
}
