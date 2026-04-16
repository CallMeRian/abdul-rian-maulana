<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('User_model');
  }

  public function index()
  {
    $data = [
      'title' => 'Data Pengguna',
      'active' => 'pengguna',
      'users' => $this->User_model->get_all()
    ];

    $this->load->view('admin/pengguna/index', $data);
  }

  public function create()
  {
    $data = [
      'title' => 'Tambah Pengguna',
      'active' => 'pengguna'
    ];

    $this->load->view('admin/pengguna/create', $data);
  }

  public function store()
  {
    $data = [
      'nama'     => $this->input->post('nama'),
      'username' => $this->input->post('username'),
      'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
      'role'     => $this->input->post('role'),
    ];

    $this->User_model->insert($data);
    redirect('admin/pengguna');
  }

  public function edit($id)
  {
    $data = [
      'title' => 'Edit Pengguna',
      'active' => 'pengguna',
      'user' => $this->User_model->get_by_id($id)
    ];

    $this->load->view('admin/pengguna/edit', $data);
  }

  public function update($id)
  {
    $data = [
      'nama'     => $this->input->post('nama'),
      'username' => $this->input->post('username'),
      'role'     => $this->input->post('role'),
    ];

    // password optional
    if ($this->input->post('password')) {
      $data['password'] = password_hash(
        $this->input->post('password'),
        PASSWORD_DEFAULT
      );
    }

    $this->db->where('id', $id);
    $this->db->update('users', $data);

    redirect('admin/pengguna');
  }


  public function delete($id)
  {
    $this->User_model->delete($id);
    redirect('admin/pengguna');
  }
}
