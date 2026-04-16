<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';
class Peminjaman extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    if (!in_array($this->session->userdata('role'), ['admin', 'user'])) {
      show_error('Akses ditolak', 403);
    }

    $this->config->load('kondisi');
    $this->load->model('Peminjaman_model');
    $this->load->model('Alat_model');
    $this->load->model('User_model');
    $this->load->model('Notification_model');
  }

  public function index()
  {
    $this->load->helper('rupiah');

    $role    = $this->session->userdata('role');
    $user_id = $this->session->userdata('user_id');

    // 🔐 FILTER DATA
    if (in_array($role, ['admin', 'petugas'])) {
      $peminjaman = $this->Peminjaman_model->getAll();
    } else {
      $peminjaman = $this->Peminjaman_model->getByUser($user_id);
    }

    $data['peminjaman']      = $peminjaman;
    $data['total_pending']   = $this->Peminjaman_model->countMenunggu();
    $data['total_aktif']     = $this->Peminjaman_model->countAktif();
    $data['total_terlambat'] = $this->Peminjaman_model->countTerlambat();
    $data['total_selesai']   = $this->Peminjaman_model->countSelesai();
    $data['notifications'] = $this->Notification_model->getUnreadByUser($user_id);
    $data['notif_count']   = $this->Notification_model->countUnread($user_id);
    $detail_id = $this->input->get('detail');
    $data['detail_id'] = $detail_id;

    if ($detail_id) {
      $data['detail'] = $this->Peminjaman_model->get_by_id($detail_id);
    }
    $this->load->view('admin/peminjaman/index', $data);
  }




  public function create()
  {
    $data = [
      'title' => 'Tambah Peminjaman',
      'active' => 'peminjaman',
      'alat' => $this->Alat_model->get_all(),
      'user' => $this->User_model->get_all()
    ];
    $this->load->view('admin/user/create', $data);
  }

  public function store()
  {
    $kode     = 'PJM-' . date('YmdHis');
    $alat_id  = $this->input->post('alat_id');
    $jumlah   = (int) $this->input->post('jumlah');

    $alat = $this->Alat_model->get_by_id($alat_id);

    if (!$alat) {
      $this->session->set_flashdata('error', 'Alat tidak ditemukan');
      redirect('peminjaman/create');
      return;
    }

    // ❌ STOK TIDAK CUKUP
    if ($jumlah > $alat->stok) {

      activity_log(
        'warning',
        'peminjaman',
        'create',
        'Gagal meminjam ' . $alat->nama_alat . ' (stok tidak cukup)',
        $alat_id
      );

      $this->session->set_flashdata(
        'error',
        'Jumlah melebihi stok tersedia (' . $alat->stok . ')'
      );
      redirect('peminjaman/create');
      return;
    }

    // ✅ DATA SIAP DISIMPAN
    $data = [
      'kode_peminjaman'  => $kode,
      'user_id'          => $this->session->userdata('user_id'),
      'alat_id'          => $alat_id,
      'jumlah'           => $jumlah,
      'kondisi_awal'     => $this->input->post('kondisi_awal'),
      'tanggal_pinjam'   => $this->input->post('tanggal_pinjam'),
      'tanggal_kembali'  => $this->input->post('tanggal_kembali'),
      'status'           => 'pending'
    ];

    $id = $this->Peminjaman_model->insert($data);

    // ✅ LOG BERHASIL
    activity_log(
      'info',
      'peminjaman',
      'create',
      'User mengajukan peminjaman ' . $alat->nama_alat . ' (' . $jumlah . ' unit)',
      $id
    );

    // Ambil semua admin
    $admins = $this->db->where('role', 'admin')->get('users')->result();

    foreach ($admins as $admin) {
      $this->Notification_model->insert([
        'user_id'   => $admin->id,
        'sender_id' => $this->session->userdata('user_id'),
        'title'     => 'Permintaan Peminjaman',
        'message'   => 'Ada pengajuan peminjaman ' . $alat->nama_alat,
        'link' => base_url('peminjaman?detail=' . $id),
      ]);
    }


    $this->session->set_flashdata('approve', 'Pengajuan berhasil');
    redirect('peminjaman');
  }



  public function delete($id)
  {
    $peminjaman = $this->Peminjaman_model->getById($id);

    if (in_array($peminjaman->status, ['approved', 'on_loan'])) {
      $this->session->set_flashdata(
        'danger',
        'Peminjaman aktif tidak boleh dihapus'
      );
      redirect('peminjaman');
      return;
    }

    $this->Peminjaman_model->delete($id);
    $this->session->set_flashdata('success', 'Data peminjaman dihapus');
    redirect('peminjaman');
  }

  // public function approve_admin($id)
  // {

  //   $kode = $peminjaman->kode_peminjaman;

  //   $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
  //   $barcode = $generator->getBarcode($kode, $generator::TYPE_CODE_128);

  //   $file = $kode . '.png';

  //   file_put_contents('./assets/barcode/' . $file, $barcode);
  //   if ($this->session->userdata('role') != 'admin') {
  //     show_error('Akses ditolak');
  //   }

  //   $peminjaman = $this->Peminjaman_model->get_by_id($id);

  //   if (!$peminjaman) {
  //     show_error('Data tidak ditemukan');
  //   }

  //   $this->Peminjaman_model->update($id, [
  //     'status' => 'approved',
  //     'barcode' => $file,
  //     'approved_at' => date('Y-m-d H:i:s'),
  //     'approved_by' => $this->session->userdata('user_id')
  //   ]);

  //   $this->Notification_model->insert([
  //     'user_id' => $peminjaman->user_id, // pemilik permintaan
  //     'sender_id' => $this->session->userdata('user_id'),
  //     'title' => 'Permintaan Disetujui',
  //     'message' => 'Permintaan kamu telah disetujui',
  //     'link' => base_url('peminjaman?detail=' . $id)
  //   ]);

  //   $this->session->set_flashdata('approveAdmin', 'Disetujui. User diarahkan ke loket.');
  //   redirect('peminjaman');
  // }

  // public function detail($id)
  // {
  //   $data = $this->Peminjaman_model->getById($id);

  //   if (!$data) {
  //     echo json_encode(['error' => 'Data tidak ditemukan']);
  //     return;
  //   }

  //   header('Content-Type: application/json');
  //   echo json_encode($data);
  // }

  public function approve_admin($id)
  {
    if ($this->session->userdata('role') != 'admin') {
      show_error('Akses ditolak');
    }

    // ambil data peminjaman dulu
    $peminjaman = $this->Peminjaman_model->get_by_id($id);

    if (!$peminjaman) {
      show_error('Data tidak ditemukan');
    }

    // kode peminjaman
    $kode = $peminjaman->kode_peminjaman;

    // generate barcode
    $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
    $barcode = $generator->getBarcode($kode, $generator::TYPE_CODE_128);

    $file = $kode . '.png';

    file_put_contents('./assets/barcode/' . $file, $barcode);

    // update database
    $this->Peminjaman_model->update($id, [
      'status' => 'approved',
      'barcode' => $file,
      'approved_at' => date('Y-m-d H:i:s'),
      'approved_by' => $this->session->userdata('user_id')
    ]);

    // kirim notifikasi
    $this->Notification_model->insert([
      'user_id' => $peminjaman->user_id,
      'sender_id' => $this->session->userdata('user_id'),
      'title' => 'Permintaan Disetujui',
      'message' => 'Permintaan peminjaman alat Anda telah disetujui. Silakan ambil alat sesuai jadwal.',
      'link' => base_url('peminjaman?detail=' . $id)
    ]);

    $this->session->set_flashdata('approveAdmin', 'Disetujui. User diarahkan ke loket.');
    redirect('peminjaman');
  }

  public function reject($id)
  {
    if ($this->session->userdata('role') != 'admin') {
      show_error('Akses ditolak');
    }

    $peminjaman = $this->Peminjaman_model->get_by_id($id);

    if (!$peminjaman) {
      show_error('Data tidak ditemukan');
    }

    $this->Peminjaman_model->update($id, [
      'status' => 'rejected',
      'alasan' => $this->input->post('alasan'), // opsional
    ]);

    $this->Notification_model->insert([
      'user_id' => $peminjaman->user_id,
      'sender_id' => $this->session->userdata('user_id'),
      'title' => 'Permintaan Ditolak',
      'message' => 'Pengajuan kamu ditolak oleh admin.',
    ]);

    redirect('peminjaman');
  }

  public function detail($id)
  {
    $data = $this->Peminjaman_model->detail($id);

    echo json_encode($data);
  }


  public function markAsRead($user_id)
  {
    $this->db->where('user_id', $user_id);
    $this->db->update('notifications', ['is_read' => 1]);
  }
}
