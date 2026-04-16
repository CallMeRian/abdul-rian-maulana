<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function index()
  {
    $data = [
      'title' => 'pengembalian',
      'active' => 'pengembalian'
    ];
    $this->load->view('admin/pengembalian/index', $data);
  }

  public function kembalikan($id)
  {
    $peminjaman = $this->Peminjaman_model->getById($id);

    if (!$peminjaman) {
      show_404();
    }

    // ❌ sudah dikembalikan
    if ($peminjaman->status !== 'disetujui') {
      $this->session->set_flashdata('error', 'Peminjaman tidak bisa dikembalikan');
      redirect('peminjaman');
      return;
    }

    // ➕ kembalikan stok
    $this->db->set('stok', 'stok+' . $peminjaman->jumlah, false)
      ->where('id', $peminjaman->alat_id)
      ->update('alat');

    // 🔄 update status
    $this->Peminjaman_model->update($id, [
      'status' => 'dikembalikan',
      'tanggal_kembali_real' => date('Y-m-d')
    ]);

    $this->session->set_flashdata('success', 'Alat berhasil dikembalikan');
    redirect('peminjaman');
  }
}
