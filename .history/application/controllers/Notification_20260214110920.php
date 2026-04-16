<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Notification extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Notification_model');
  }

  // public function read($id)
  // {
  //   $notif = $this->db
  //     ->where('id', $id)
  //     ->get('notifications')
  //     ->row();

  //   if (!$notif) {
  //     show_404();
  //   }

  //   // pastikan hanya pemilik notif yang bisa akses
  //   if ($notif->user_id != $this->session->userdata('user_id')) {
  //     show_error('Akses ditolak');
  //   }

  //   // update jadi sudah dibaca
  //   $this->db->where('id', $id);
  //   $this->db->update('notifications', ['is_read' => 1]);

  //   // redirect ke link asli
  //   redirect($notif->link);
  // }

  public function read($id)
  {
    $this->Notification_model->markAsRead($id);
    redirect($_SERVER['HTTP_REFERER']);
  }
}
