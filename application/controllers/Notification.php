<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Notification extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Notification_model');
  }

  public function read($id)
  {
    $notif = $this->db
      ->where('id', $id)
      ->get('notifications')
      ->row();

    if (!$notif) {
      show_404();
    }

    if ($notif->user_id != $this->session->userdata('user_id')) {
      show_error('Akses ditolak');
    }

    // HAPUS notifikasi setelah diklik
    $this->db->where('id', $id);
    $this->db->delete('notifications');

    // Redirect ke halaman pengembalian
    redirect('peminjaman');
  }
}
