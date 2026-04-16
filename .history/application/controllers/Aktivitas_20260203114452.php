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

  public function test_log()
  {
    activity_log(
      'error',
      'test',
      'debug',
      'INI TEST ERROR LOG'
    );

    echo 'SELESAI';
  }

  public function markRead()
  {
    $data = json_decode(file_get_contents("php://input"), true);
    $ids = $data['ids'] ?? [];

    if (empty($ids)) {
      echo json_encode(['success' => false]);
      return;
    }

    $this->Log_model->mark_as_read($ids);
    echo json_encode(['success' => true]);
  }
}
