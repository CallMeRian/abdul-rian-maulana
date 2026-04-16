<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();

    // cek login
    if (!$this->session->userdata('login')) {
      redirect('auth/login');
    }
  }

  public function index()
  {
    $role = $this->session->userdata('role');

    $data = [
      'active' => 'dashboard',
      'title' => 'Dashboard'
    ];

    // redirect / load view sesuai role
    switch ($role) {
      case 'admin':
        $data['title'] = 'Dashboard Admin';
        $this->load->view('admin/dashboard/index', $data);
        break;

      case 'petugas':
        $data['title'] = 'Dashboard Petugas';
        $this->load->view('petugas/dashboard/index', $data);
        break;

      case 'user':
        $data['title'] = 'Dashboard User';
        $this->load->view('user/dashboard/index', $data);
        break;

      default:
        redirect('auth/login');
    }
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
    $foto = null;

    // ===== UPLOAD FOTO =====
    if (!empty($_FILES['foto']['name'])) {

      $config['upload_path']   = FCPATH . 'assets/img/users/';
      $config['allowed_types'] = 'jpg|jpeg|png';
      $config['max_size']      = 2048;
      $config['encrypt_name']  = TRUE;

      $this->load->library('upload', $config);

      if ($this->upload->do_upload('foto')) {
        $foto = $this->upload->data('file_name');
      } else {
        // echo $this->upload->display_errors();
        // die;
        $foto = null;
      }
    }

    // ===== SIMPAN DATA =====
    $data = [
      'nama' => $this->input->post('nama'),
      'username' => $this->input->post('username'),
      'password' => md5($this->input->post('password')), // 🔥 MD5
      'role' => $this->input->post('role'),
      'foto' => $foto
    ];

    $this->User_model->insert($data);

    $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan');
    redirect('pengguna');



    redirect('pengguna');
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

    if ($this->input->post('password')) {
      $data['password'] = md5($this->input->post('password'));
    }

    // 🔥 HANDLE FOTO BARU
    if (!empty($_FILES['foto']['name'])) {
      $user = $this->User_model->get_by_id($id);

      // hapus foto lama
      if ($user && $user->foto && file_exists(FCPATH . 'assets/img/users/' . $user->foto)) {
        unlink(FCPATH . 'assets/img/users/' . $user->foto);
      }

      $data['foto'] = $this->_upload_foto();
    }

    $this->User_model->update($id, $data);
    $this->session->set_flashdata('success', 'Pengguna berhasil diedit');

    redirect('pengguna');
  }


  public function delete($id)
  {
    $this->User_model->delete($id);
    $this->session->set_flashdata('success', 'Pengguna berhasil dihapus');
    redirect('pengguna');
  }
}
