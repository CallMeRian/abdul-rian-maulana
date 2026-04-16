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

  public function count_unread()
  {
    $total = $this->Log_model->count_unread();
    echo json_encode(['total' => $total]);
  }

<script>
function deleteLogs(ids) {
  fetch("<?= base_url('aktivitas/delete_logs') ?>", {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ ids })
  })
  .then(res => res.json())
  .then(res => {
    if (res.status === 'ok') {

      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Log berhasil dihapus ✅',
        timer: 1800,
        showConfirmButton: false
      });

      // hapus row tabel tanpa reload
      ids.forEach(id => {
        const checkbox = document.querySelector(`.log-select[value="${id}"]`);
        if (checkbox) {
          checkbox.closest('tr').remove();
        }
      });

    } else {
      Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: 'Log gagal dihapus ❌'
      });
    }
  })
  .catch(() => {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Terjadi kesalahan server'
    });
  });
}
</script>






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
