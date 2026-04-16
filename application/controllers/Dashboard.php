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

    $user_id = $this->session->userdata('user_id');

    $this->load->helper('date');
    $this->load->model('User_model');
    $this->load->model('Peminjaman_model');
    $this->load->model('Log_model');
    $this->load->model('Dashboard_model');
    $this->load->model('Notification_model');


    $data = [
      'title'                    => 'Dashboard Admin',
      'active'                   => 'dashboard',
      'total_user'               => $this->User_model->total_user(),
      'peminjaman_hari_ini'      => $this->Peminjaman_model->total_peminjaman_hari_ini(),
      'total_denda'         => $this->Peminjaman_model->total_denda(),
      'latest_peminjaman' => $this->Peminjaman_model->getLatest(5),
      'log_aktivitas' => $this->Log_model->getLatest(5),
      'totalMenunggu'     => $this->Dashboard_model->count_menunggu(),
      'totalDikembalikan' => $this->Dashboard_model->count_dikembalikan(),
      'totalTerlambat'    => $this->Dashboard_model->count_terlambat(),
      'totalRusak'        => $this->Dashboard_model->count_rusak(),
      'total_dipinjam'  => $this->Dashboard_model->count_on_loan($user_id),
      'total_menunggu'  => $this->Dashboard_model->count_pending($user_id),
      'total_terlambat' => $this->Dashboard_model->count_late($user_id),
      'total_selesai'   => $this->Dashboard_model->count_returned($user_id),
      'total_denda'     => $this->Dashboard_model->sum_denda($user_id),
      'riwayat'         => $this->Dashboard_model->get_riwayat_pengembalian($user_id),
      'notifications'   => $this->Notification_model->getUnreadByUser($user_id),
      'notif_count'   => $this->Notification_model->countUnread($user_id)
    ];

    $this->load->view('admin/dashboard/index', $data);
  }
}
