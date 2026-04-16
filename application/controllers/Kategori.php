<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Kategori_model');
    $this->load->model('Notification_model');
  }

  // LIST
  public function index()
  {
    $data = [
      'title' => 'Kategori',
      'active' => 'kategori',
      'kategori' => $this->Kategori_model->getAll()
    ];
    $this->load->view('admin/kategori/index', $data);
  }

  // FORM TAMBAH
  public function create()
  {
    $data = [
      'title' => 'Tambah Kategori',
      'active' => 'kategori'
    ];
    $this->load->view('admin/kategori/create', $data);
  }

  // SIMPAN
  public function store()
  {
    $data = [
      'nama_kategori' => $this->input->post('nama_kategori')
    ];

    $this->Kategori_model->insert($data);
    $this->session->set_flashdata('success', 'kategori alat berhasil ditambahkan');

    redirect('kategori');
  }

  // FORM EDIT
  public function edit($id)
  {
    $data = [
      'title' => 'Edit Kategori',
      'active' => 'kategori',
      'kategori' => $this->Kategori_model->getById($id)
    ];
    $this->load->view('admin/kategori/edit', $data);
  }

  // UPDATE
  public function update($id)
  {
    $data = [
      'nama_kategori' => $this->input->post('nama_kategori')
    ];

    $this->Kategori_model->update($id, $data);
    $this->session->set_flashdata('success', ' kategori Alat berhasil diedit');

    redirect('kategori');
  }

  // DELETE (AMAN)
  public function delete($id)
  {
    // cek dipakai alat atau tidak
    $cek = $this->db->get_where('alat', ['kategori_id' => $id])->num_rows();

    if ($cek > 0) {
      $this->session->set_flashdata('danger', ' Error Kategori masih dipakai alat!');
      redirect('kategori');
      return;
    }

    $this->Kategori_model->delete($id);
    $this->session->set_flashdata('success', 'Alat berhasil dihapus');

    redirect('kategori');
  }
}
