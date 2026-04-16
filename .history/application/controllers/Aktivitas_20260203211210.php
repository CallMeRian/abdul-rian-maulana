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

  public function mark_read($id)
  {
    $this->db->where('id', $id)
      ->update('log_aktivitas', ['is_read' => 1]);

    echo json_encode(['status' => 'ok']);
  }

  function markLogAsRead(id) {
  fetch(`<?= base_url('aktivitas/mark_read/') ?>${id}`, {
    method: 'POST'
  })
  .then(res => res.json())
  .then(res => {
    if (res.status === 'ok') {

      // cari container tombol berdasarkan data-id
      const container = document.querySelector(
        `.action-buttons[data-id="${id}"]`
      );

      if (!container) return;

      // hapus tombol centang
      const btn = container.querySelector('.btn-mark');
      if (btn) btn.remove();

      // tampilkan badge
      container.insertAdjacentHTML(
        'beforeend',
        `<span class="badge badge-secondary">Sudah dibaca</span>`
      );
    }
  });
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
