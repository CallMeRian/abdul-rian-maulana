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
    // Konfigurasi upload
    $config['upload_path'] = './uploads/avatars/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size'] = 2048; // 2MB
    $config['encrypt_name'] = TRUE;

    $this->upload->initialize($config);

    $data = [
      'nama'     => $this->input->post('nama'),
      'username' => $this->input->post('username'),
      'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
      'role'     => $this->input->post('role'),
    ];

    // Upload avatar jika ada
    if (!empty($_FILES['avatar']['name'])) {
      if ($this->upload->do_upload('avatar')) {
        $upload_data = $this->upload->data();
        $data['avatar'] = $upload_data['file_name'];
      } else {
        $error = $this->upload->display_errors();
        $this->session->set_flashdata('error', $error);
        redirect('pengguna/create');
      }
    }

    $this->User_model->insert($data);
    $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan');
    redirect('pengguna');
  }

  public function update($id)
  {
    // Konfigurasi upload
    $config['upload_path'] = './uploads/avatars/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size'] = 2048;
    $config['encrypt_name'] = TRUE;

    $this->upload->initialize($config);

    $data = [
      'nama'     => $this->input->post('nama'),
      'username' => $this->input->post('username'),
      'role'     => $this->input->post('role'),
    ];

    // Upload avatar baru jika ada
    if (!empty($_FILES['avatar']['name'])) {
      if ($this->upload->do_upload('avatar')) {
        $upload_data = $this->upload->data();
        $data['avatar'] = $upload_data['file_name'];

        // Hapus avatar lama jika ada
        $user = $this->User_model->get_by_id($id);
        if ($user->avatar && file_exists('./uploads/avatars/' . $user->avatar)) {
          unlink('./uploads/avatars/' . $user->avatar);
        }
      } else {
        $error = $this->upload->display_errors();
        $this->session->set_flashdata('error', $error);
        redirect('pengguna/edit/' . $id);
      }
    }

    // Update password jika diisi
    if ($this->input->post('password')) {
      $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
    }

    $this->User_model->update($id, $data);
    $this->session->set_flashdata('success', 'Pengguna berhasil diperbarui');
    redirect('pengguna');
  }

  public function delete($id)
  {
    // Hapus avatar file jika ada
    $user = $this->User_model->get_by_id($id);
    if ($user->avatar && file_exists('./uploads/avatars/' . $user->avatar)) {
      unlink('./uploads/avatars/' . $user->avatar);
    }

    $this->User_model->delete($id);
    $this->session->set_flashdata('success', 'Pengguna berhasil dihapus');
    redirect('pengguna');
  }
}
