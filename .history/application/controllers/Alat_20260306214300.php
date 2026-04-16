<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Alat extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Alat_model');
    $this->load->model('Kategori_model');
    $this->load->model('Notification_model');
  }

  public function index()
  {
    $this->load->model('Alat_model');
    $data = [
      'title' => 'Data Alat',
      'active' => 'alat',
      'alat' => $this->Alat_model->get_all(),
      'total_alat' => $this->Alat_model->countAll(),
      'alat_baik' => $this->Alat_model->countBaik(),
      'alat_rusak' => $this->Alat_model->countRusak(),
      'stok_kritis' => $this->Alat_model->countStokKritis()
    ];
    $this->load->view('admin/alat/index', $data);
  }

  public function create()
  {
    $data = [
      'title' => 'Tambah Alat',
      'active' => 'alat',
      'kategori' => $this->Kategori_model->getAll()
    ];
    $this->load->view('admin/alat/create', $data);
  }

  public function store()

  {
    $kode_alat = $this->Alat_model->generate_kode_alat();

    // Konfigurasi upload
    $config['upload_path']   = './assets/img/alat/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048; // 2MB
    $config['encrypt_name']  = true;

    $this->load->library('upload', $config);

    $gambar = null;

    if ($this->upload->do_upload('gambar')) {
      $upload_data = $this->upload->data();
      $gambar = $upload_data['file_name'];
    }

    $data = [
      'nama_alat' => $this->input->post('nama_alat'),
      'kode_alat' => $kode_alat,
      'kategori_id' => $this->input->post('kategori_id'),
      'kondisi' => $this->input->post('kondisi'),
      'lokasi' => $this->input->post('lokasi'),
      'harga' => $this->input->post('harga'),
      'stok' => $this->input->post('stok'),
      'gambar' => $gambar
    ];

    $this->Alat_model->insert($data);
    $this->session->set_flashdata('success', 'alat berhasil ditambahkan');

    redirect('alat');
  }

  public function edit($id)
  {
    $data = [
      'title' => 'Edit Alat',
      'active' => 'alat',
      'alat' => $this->Alat_model->get_by_id($id)
    ];
    $this->load->view('admin/alat/edit', $data);
  }

  public function update($id)
  {

    $alat = $this->db->get_where('alat', ['id' => $id])->row();

    $data = [
      'nama_alat' => $this->input->post('nama_alat'),
      'kode_alat' => $this->input->post('kode_alat'),
      'kondisi' => $this->input->post('kondisi'),
      'lokasi' => $this->input->post('lokasi'),
      'stok' => $this->input->post('stok'),
      'gambar' => $gambar;
    ];

    if (!empty($_FILES['gambar']['name'])) {

      $config['upload_path']   = './assets/img/alat/';
      $config['allowed_types'] = 'jpg|jpeg|png';
      $config['max_size']      = 2048;
      $config['file_name']     = md5(time());

      $this->load->library('upload', $config);

      if ($this->upload->do_upload('gambar')) {

        $upload = $this->upload->data();

        // hapus gambar lama
        if ($alat->gambar != '' && file_exists('./assets/img/alat/' . $alat->gambar)) {
          unlink('./assets/img/alat/' . $alat->gambar);
        }
      }


      $data['gambar'] = $upload['file_name'];
    }

    $this->Alat_model->update($id, $data);
    $this->session->set_flashdata('success', 'Alat berhasil diedit');

    redirect('alat');
  }

  public function delete($id)
  {
    $this->Alat_model->delete($id);
    $this->session->set_flashdata('success', 'Alat berhasil dihapus');
    redirect('alat');
  }


  public function detail($id)
  {
    $alat = $this->db->get_where('alat', ['id' => $id])->row();
    echo json_encode($alat);
  }
}
