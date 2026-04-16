<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengembalian extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pengembalian');
  }

  public function index()
  {
    $peminjaman = $this->Model_pengembalian->getPeminjamanAktif();

    foreach ($peminjaman as $p) {

      // total denda
      $p->total_denda = $this->Model_pengembalian->getTotalDenda($p->id);

      // =========================
      // HITUNG HARI TELAT
      // =========================
      $hari_telat = 0;

      if (!empty($p->tanggal_kembali)) {
        $deadline = new DateTime($p->tanggal_kembali);
        $today    = new DateTime(date('Y-m-d'));

        if ($today > $deadline) {
          $hari_telat = $deadline->diff($today)->days;
        }
      }

      $p->hari_telat = $hari_telat;
    }

    $timeline = $this->Model_pengembalian->get_for_timeline();
    foreach ($timeline as $t) {

      $t->total_denda = $this->Model_pengembalian->getTotalDenda($t->id);

      // =========================
      // HITUNG HARI TELAT TIMELINE
      // =========================
      $hari_telat = 0;

      if (!empty($t->tanggal_kembali)) {
        $deadline = new DateTime($t->tanggal_kembali);
        $today    = new DateTime(date('Y-m-d'));

        if ($today > $deadline) {
          $hari_telat = $deadline->diff($today)->days;
        }
      }

      $t->hari_telat = $hari_telat;
    }

    $data = [
      'title' => 'Pengembalian Alat',
      'active' => 'pengembalian',
      'peminjaman' => $peminjaman,
      'timeline' => $timeline
    ];

    $this->load->view('admin/pengembalian/index', $data);
  }



  // UPDATE
  public function simpan_kembalian()
  {
    $id = $this->input->post('peminjaman_id');
    $kondisi_akhir = $this->input->post('kondisi_akhir');
    $jumlah_hilang = (int) $this->input->post('jumlah_hilang');

    $p = $this->Model_pengembalian->getById($id);
    if (!$p) {
      show_error('Data peminjaman tidak ditemukan');
    }

    if ($jumlah_hilang < 0) $jumlah_hilang = 0;
    if ($jumlah_hilang > $p->jumlah) {
      show_error('Jumlah barang hilang melebihi jumlah pinjam');
    }

    $kondisi_awal = $p->kondisi_awal;

    // ================= TELAT =================
    $deadline = new DateTime($p->tanggal_kembali);
    $real     = new DateTime(date('Y-m-d'));

    if ($real > $deadline) {
      $hari_telat = $deadline->diff($real)->days;
      $nominal = $hari_telat * 5000;

      if (!$this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'telat'
      ])->row()) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'telat',
          'nominal' => $nominal,
          'keterangan' => "$hari_telat hari telat",
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ================= HILANG =================
    if ($jumlah_hilang > 0) {
      $nominal_hilang = $jumlah_hilang * 100000;

      if (!$this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'hilang'
      ])->row()) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'hilang',
          'nominal' => $nominal_hilang,
          'keterangan' => "$jumlah_hilang barang hilang",
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ================= RUSAK =================
    $dendaMap = [
      'baik' => 0,
      'ringan' => 20000,
      'sedang' => 50000,
      'berat' => 100000
    ];

    if (
      isset($dendaMap[$kondisi_akhir]) &&
      $dendaMap[$kondisi_akhir] > ($dendaMap[$kondisi_awal] ?? 0)
    ) {
      $selisih = $dendaMap[$kondisi_akhir] - ($dendaMap[$kondisi_awal] ?? 0);

      if (!$this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'rusak'
      ])->row()) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'rusak',
          'nominal' => $selisih,
          'keterangan' => 'Kerusakan alat',
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ================= UPDATE =================
    $this->db->where('id', $id)->update('peminjaman', [
      'kondisi_akhir' => $kondisi_akhir,
      'status' => 'dikembalikan',
      'tanggal_kembali_real' => date('Y-m-d')
    ]);

    $this->session->set_flashdata(
      'requestComfirmPengembalian',
      'Pengembalian berhasil disimpan'
    );

    redirect('pengembalian');
  }
}

  public function simpan_kembalian()
  {
    $id = $this->input->post('peminjaman_id');
    $kondisi_akhir = $this->input->post('kondisi_akhir');
    $jumlah_hilang = (int) $this->input->post('jumlah_hilang');

    $p = $this->Model_pengembalian->getById($id);
    if (!$p) {
      show_error('Data peminjaman tidak ditemukan');
    }

    if ($jumlah_hilang < 0) $jumlah_hilang = 0;
    if ($jumlah_hilang > $p->jumlah) {
      show_error('Jumlah barang hilang melebihi jumlah pinjam');
    }

    $kondisi_awal = $p->kondisi_awal;

    // ================= TELAT =================
    $deadline = new DateTime($p->tanggal_kembali);
    $real     = new DateTime(date('Y-m-d'));

    if ($real > $deadline) {
      $hari_telat = $deadline->diff($real)->days;
      $nominal = $hari_telat * 5000;

      if (!$this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'telat'
      ])->row()) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'telat',
          'nominal' => $nominal,
          'keterangan' => "$hari_telat hari telat",
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ================= HILANG =================
    if ($jumlah_hilang > 0) {
      $nominal_hilang = $jumlah_hilang * 100000;

      if (!$this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'hilang'
      ])->row()) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'hilang',
          'nominal' => $nominal_hilang,
          'keterangan' => "$jumlah_hilang barang hilang",
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ================= RUSAK =================
    $dendaMap = [
      'baik' => 0,
      'ringan' => 20000,
      'sedang' => 50000,
      'berat' => 100000
    ];

    if (
      isset($dendaMap[$kondisi_akhir]) &&
      $dendaMap[$kondisi_akhir] > ($dendaMap[$kondisi_awal] ?? 0)
    ) {
      $selisih = $dendaMap[$kondisi_akhir] - ($dendaMap[$kondisi_awal] ?? 0);

      if (!$this->db->get_where('denda', [
        'peminjaman_id' => $id,
        'jenis' => 'rusak'
      ])->row()) {
        $this->db->insert('denda', [
          'peminjaman_id' => $id,
          'jenis' => 'rusak',
          'nominal' => $selisih,
          'keterangan' => 'Kerusakan alat',
          'created_at' => date('Y-m-d H:i:s')
        ]);
      }
    }

    // ================= UPDATE =================
    $this->db->where('id', $id)->update('peminjaman', [
      'kondisi_akhir' => $kondisi_akhir,
      'status' => 'dikembalikan',
      'tanggal_kembali_real' => date('Y-m-d')
    ]);

    $this->session->set_flashdata(
      'requestComfirmPengembalian',
      'Pengembalian berhasil disimpan'
    );

    redirect('pengembalian');
  }



  public function proses_pengembalian($id, $tanggal)
  {
    return $this->db
      ->where('id', $id)
      ->update('peminjaman', [
        'status' => 'dikembalikan',
        'tanggal_kembali_real' => $tanggal
      ]);
  }
}
