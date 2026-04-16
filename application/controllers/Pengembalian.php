<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    if (!$this->session->userdata('login')) {
      redirect('auth/login');
    }

    if ($this->session->userdata('role') !== 'petugas') {
      show_error('Akses ditolak', 403);
    }

    $this->load->model('Model_pengembalian');
    $this->load->model('Notification_model');
  }

  // =====================================
  // LIST PEMINJAMAN AKTIF (ON LOAN)
  // =====================================
  public function index()
  {
    $peminjaman = $this->Model_pengembalian->getPeminjamanAktif();


    foreach ($peminjaman as $p) {
      $p->total_denda = $p->denda; // langsung dari tabel peminjaman
      $p->hari_telat = $this->_hitungHariTelat($p->tanggal_kembali);
    }

    $timeline = $this->Model_pengembalian->get_for_timeline();
    foreach ($timeline as $t) {
      $t->total_denda = $t->denda;
      $t->hari_telat = $this->_hitungHariTelat($t->tanggal_kembali);
    }

    $data = [
      'title' => 'Pengembalian Alat',
      'active' => 'pengembalian',
      'peminjaman' => $peminjaman,
      'timeline' => $timeline,
      'total_denda' => $this->Model_pengembalian->getTotalDenda()
    ];

    $this->load->view('admin/pengembalian/index', $data);
  }

  // =====================================
  // FORM PENGEMBALIAN
  // =====================================
  public function kembalikan($id)
  {
    $peminjaman = $this->Model_pengembalian->getById($id);

    if (!$peminjaman || $peminjaman->status !== 'on_loan') {
      $this->session->set_flashdata('danger', 'Data tidak valid');
      redirect('pengembalian');
    }

    $hari_telat = $this->_hitungHariTelat($peminjaman->tanggal_kembali);
    $estimasi_telat = $hari_telat * 5000;


    $data = [
      'peminjaman' => $peminjaman,
      'hari_telat' => $hari_telat,
      'estimasi_telat' => $estimasi_telat,
    ];

    $this->load->view('admin/pengembalian/form_kembalikan', $data);
  }

  // =====================================
  // SIMPAN PENGEMBALIAN
  // =====================================
  public function simpan_kembalian()
  {
    $id = $this->input->post('peminjaman_id');
    $kondisi_akhir = $this->input->post('kondisi_akhir');
    $jumlah_hilang = (int)$this->input->post('jumlah_hilang');

    $p = $this->Model_pengembalian->getById($id);
    if (!$p || $p->status !== 'on_loan') {
      show_error('Data peminjaman tidak valid');
    }

    if ($jumlah_hilang > $p->jumlah) {


      activity_log(
        'warning',
        'pengembalian',
        'item_lost',
        'Barang Terlalu Melibihi ' . $p->nama_alat . '(' . $jumlah_hilang . ' unit)',
      );

      $this->session->set_flashdata(
        'fullBarang',
        'Jumlah barang hilang melebihi jumlah dipinjam'
      );
      redirect('pengembalian/kembalikan/' . $id);
    }

    $hari_telat = $this->_hitungHariTelat($p->tanggal_kembali);
    $denda = 0;

    if ($hari_telat > 0) {
      $denda = $hari_telat * 5000;
    }

    $this->db->where('id', $id)->update('peminjaman', [
      'kondisi_akhir' => $kondisi_akhir,
      'status' => 'returned',
      'tanggal_kembali_real' => date('Y-m-d'),
      'denda' => $denda
    ]);


    // // ================= TELAT =================
    // $hari_telat = $this->_hitungHariTelat($p->tanggal_kembali);
    // if ($hari_telat > 0) {
    //   $this->_insertDenda($id, 'telat', $hari_telat * 5000, "$hari_telat hari telat");
    // }

    // // ================= HILANG =================
    // if ($jumlah_hilang > 0) {
    //   $this->_insertDenda(
    //     $id,
    //     'hilang',
    //     $jumlah_hilang * 100000,
    //     "$jumlah_hilang barang hilang"
    //   );
    // }

    // // ================= RUSAK =================
    // $this->_prosesKerusakan($id, $p->kondisi_awal, $kondisi_akhir);

    // ================= UPDATE PEMINJAMAN =================
    $this->db->where('id', $id)->update('peminjaman', [
      'kondisi_akhir' => $kondisi_akhir,
      'status' => 'returned',
      'tanggal_kembali_real' => date('Y-m-d')
    ]);

    // ================= TAMBAH STOK =================
    $this->db->set('stok', 'stok + ' . (int)$p->jumlah, false)
      ->where('id', $p->alat_id)
      ->update('alat');

    activity_log(
      'info',
      'peminjaman',
      'return',
      'User mengembalikan ' . $p->nama_alat . ' (' . $p->jumlah . ' unit)',
      $id
    );


    $this->session->set_flashdata(
      'success',
      'Pengembalian berhasil'
    );

    redirect('pengembalian');
  }

  // =====================================
  // HELPER: HITUNG TELAT
  // =====================================
  private function _hitungHariTelat($tanggal_kembali)
  {
    if (!$tanggal_kembali) return 0;

    $deadline = new DateTime($tanggal_kembali);
    $today = new DateTime(date('Y-m-d'));

    return ($today > $deadline) ? $deadline->diff($today)->days : 0;
  }

  // =====================================
  // HELPER: INSERT DENDA
  // =====================================
  private function _insertDenda($peminjaman_id, $jenis, $nominal, $keterangan)
  {
    if (!$this->db->get_where('denda', [
      'peminjaman_id' => $peminjaman_id,
      'jenis' => $jenis
    ])->row()) {
      $this->db->insert('denda', [
        'peminjaman_id' => $peminjaman_id,
        'jenis' => $jenis,
        'nominal' => $nominal,
        'keterangan' => $keterangan,
        'created_at' => date('Y-m-d H:i:s')
      ]);
    }
  }

  // =====================================
  // HELPER: KERUSAKAN
  // =====================================
  private function _prosesKerusakan($id, $awal, $akhir)
  {
    $map = [
      'baik' => 0,
      'ringan' => 20000,
      'sedang' => 50000,
      'berat' => 100000
    ];

    if (isset($map[$akhir]) && $map[$akhir] > ($map[$awal] ?? 0)) {
      $selisih = $map[$akhir] - ($map[$awal] ?? 0);

      $this->_insertDenda($id, 'rusak', $selisih, 'Kerusakan alat');
    }
  }

  public function delete($id)
  {
    $data = $this->Model_pengembalian->get_by_id($id);

    if (!$data) {
      $this->session->set_flashdata('danger', 'Data tidak ditemukan');
      redirect('pengembalian');
      return;
    }

    if ($data->status === 'on_loan') {
      $this->session->set_flashdata(
        'danger',
        'Data masih dipinjam, tidak bisa dihapus'
      );
      redirect('pengembalian');
      return;
    }

    $this->db->where('id', $id)->delete('peminjaman');
    $this->session->set_flashdata(
      'success',
      'Data pengembalian berhasil dihapus'
    );
    redirect('pengembalian');
  }

  public function cetak()
  {
    $data['laporan'] = $this->Model_pengembalian->get_laporan_pengembalian();
    $data['title'] = 'Laporan Pengembalian Alat';

    $this->load->view('admin/pengembalian/cetak_laporan', $data);
  }
}
