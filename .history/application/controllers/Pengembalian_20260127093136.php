<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pengembalian');
  }

  // READ
  public function index()
  {
    $data = [
      'title' => 'Pengembalian Alat',
      'active' => 'pengembalian',
      'peminjaman' => $this->Model_pengembalian->getPeminjamanAktif()
    ];

    $this->load->view('admin/pengembalian/index', $data);
  }

  // UPDATE
  public function kembalikan($id)
  {
    if ($this->input->post()) {

      $proses = $this->Model_pengembalian->proses_pengembalian(
        $id,
        $this->input->post('tanggal_kembali')
      );

      if (!$proses) {
        $this->session->set_flashdata('danger', 'Data tidak valid / sudah dikembalikan');
        redirect('pengembalian');
        return;
      }

      $this->session->set_flashdata('success', 'Alat berhasil dikembalikan');
      redirect('pengembalian');
    }

    $data['peminjaman'] = $this->Model_pengembalian->getById($id);
    $this->load->view('admin/pengembalian/kembalikan', $data);
  }

  public function riwayat()
  {
    $data['title'] = 'Riwayat Pengembalian';
    $data['active'] = 'pengembalian';

    $data['riwayat'] = $this->Model_pengembalian->get_riwayat();

    $this->load->view('admin/layout/header', $data);
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/pengembalian/riwayat', $data);
    $this->load->view('admin/layout/footer');
  }
}
