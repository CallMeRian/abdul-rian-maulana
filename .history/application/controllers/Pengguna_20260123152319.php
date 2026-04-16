<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'pengguna',
      'active' => 'pengguna'
    ];
    $this->load->view('admin/pengguna/index', $data);
  }

  // 👉 HALAMAN REGISTER
  public function create()
  {
    $data = [
      'title' => 'Tambah Pengguna',
      'active' => 'pengguna'
    ];

    $this->load->view('admin/pengguna/register', $data);
  }
}
