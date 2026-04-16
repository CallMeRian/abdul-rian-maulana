<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Aktivitas extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();

    if (!$this->session->userdata('login')) {
      redirect('auth/login');
    }

    if ($this->session->userdata('role') !== 'admin') {
      show_error('Akses ditolak', 403);
    }

    $this->load->model('Log_model');
    $this->load->model('Notification_model');
  }

  public function index()
  {
    $data = [
      'title' => 'aktivitas ',
      'active' => 'aktivitas'
    ];
    $this->load->view('admin/aktivitas/index', $data);
  }

  public function get_logs()
  {
    $filter = ['module' => $this->input->get('module'), 'level' => $this->input->get('level')];
    $data = $this->Log_model->get_logs($filter);
    echo json_encode($data);
  }

  public function mark_read($id)
  {
    $this->db->where('id', $id)
      ->update('log_aktivitas', ['is_read' => 1]);

    echo json_encode(['status' => 'ok']);
  }

  public function count_unread()
  {
    $total = $this->Log_model->count_unread();
    echo json_encode(['total' => $total]);
  }

  public function delete_logs()
  {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!isset($input['ids']) || empty($input['ids'])) {
      echo json_encode(['status' => 'error']);
      return;
    }

    $this->db->where_in('id', $input['ids']);
    $this->db->delete('log_aktivitas');

    echo json_encode(['status' => 'ok']);
  }






  // public function test_log()
  // {
  //   activity_log(
  //     'error',
  //     'test',
  //     'debug',
  //     'INI TEST ERROR LOG'
  //   );

  //   echo 'SELESAI';
  // }
}
