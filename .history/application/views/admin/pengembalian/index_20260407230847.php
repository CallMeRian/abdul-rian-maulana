<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- Content Area -->
  <div class="content-area">

    <?php if ($this->session->flashdata('requestComfirmPengembalian')): ?>
      <div
        id="notif-success"
        style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
        <i class="fas fa-circle-check" style="color:#12b76a;font-size:18px;"></i>
        <?= $this->session->flashdata('requestComfirmPengembalian') ?>
      </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
      <div
        id="notif-success"
        style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
        <i class="fas fa-circle-check" style="color:#12b76a;font-size:18px;"></i>
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>
    <!-- Page Header dengan Tombol Aksi -->
    <div class="page-header with-actions">
      <div>
        <h1><i class="fas fa-undo-alt"></i> Data Pengembalian Alat</h1>
        <p>Kelola proses pengembalian alat, verifikasi kondisi, dan kelola denda</p>
      </div>
      <div class="page-actions">
        <button class="btn-refresh" id="btnRefresh">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
        <a href="<?= base_url('pengembalian/cetak') ?>"
          target="_blank"
          class="btn btn-primary">
          <i class="fas fa-print"></i> Cetak Laporan
        </a>

      </div>
    </div>



    <!-- Quick Stats -->
    <div class="quick-stats-grid">
      <div class="card quick-stat-card">
        <div class="card-header">
          <h4><i class="fas fa-money-bill-wave"></i> Total Denda</h4>
        </div>
        <div class="card-body">
          <div class="quick-stat-value">
            <h3>Rp <?= number_format($total_denda, 0, ',', '.') ?></h3>
            <p class="stat-change positive">
              <i class="fas fa-arrow-up"></i> 12% dari bulan lalu
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
      <button class="quick-action-btn" id="btnVerifikasiSemua">
        <i class="fas fa-check-double"></i> Verifikasi Semua
      </button>
      <button class="quick-action-btn" id="btnGenerateLaporan">
        <i class="fas fa-file-pdf"></i> Generate Laporan Bulanan
      </button>
      <button class="quick-action-btn" id="btnReminderDenda">
        <i class="fas fa-envelope"></i> Kirim Tagihan Denda
      </button>
    </div>

    <!-- Tabel Data Pengembalian -->
    <div class="card table-card">
      <div class="card-header">
        <h3>Daftar Pengembalian</h3>
        <div class="table-info">
          <span id="tableInfo">Menampilkan 0 dari 0 pengembalian</span>
          <div class="view-controls">
            <button class="view-control-btn active" data-view="table">
              <i class="fas fa-list"></i>
            </button>

            <button class="view-control-btn" data-view="timeline">
              <i class="fas fa-stream"></i>
            </button>
          </div>
        </div>
      </div>




      <!-- Tampilan Tabel -->
      <div class="card-body table-view" id="tableView">
        <div class="table-responsive">
          <table id="tabelPengembalian">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Jatuh Tempo</th>
                <th>Telat</th>
                <?php if ($this->session->userdata('role') === 'petugas'): ?>

                  <th>Aksi</th>
                <?php endif; ?>
              </tr>

            </thead>
            <tbody id="tbodyPengembalian">
              <?php foreach ($peminjaman as $p): ?>
                <tr class="row-item">
                  <td><?= $p->kode_peminjaman ?></td>
                  <td><?= $p->nama_peminjam ?></td>
                  <td><?= $p->nama_alat ?></td>
                  <td><?= $p->jumlah ?></td>
                  <td><?= date('d M Y', strtotime($p->tanggal_kembali)) ?></td>
                  <td>
                    <?php if ($p->status === 'returned'): ?>
                      <span class="status-badge-pengembalian status-selesai">Selesai</span>
                    <?php elseif ($p->hari_telat > 0): ?>
                      <span class="status-badge-peminjaman status-terlambat">
                        <?= $p->hari_telat ?> hari
                      </span>
                    <?php else: ?>
                      <span class="status-badge-pengembalian status-terverifikasi">terverifikasi</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if ($p->status === 'on_loan'): ?>
                      <a href="<?= base_url('pengembalian/kembalikan/' . $p->id) ?>"
                        class="btn-action btn-edit btn-delete"
                        data-title="Note"
                        data-text="Pastikan barang diperiksa terlebih dahulu Barang yang mengelami kerusakan terhitung denda"
                        data-url="<?= base_url('pengembalian/kembalikan/' . $p->id) ?>">
                        <i class="fas fa-check"></i>
                      </a>
                    <?php else: ?>
                      <a href="#"
                        class="btn-action btn-hapus btn-confirm"
                        data-title="Hapus Data?"
                        data-text="Data Yang sudah Dihapus Tidak Dapat Dikembalikan"
                        data-url="<?= base_url('pengembalian/delete/' . $p->id) ?>">
                        <i class="fas fa-trash"></i>
                      </a>
                    <?php endif; ?>
                  </td>


                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="pagination" data-table="tabelPengembalian">
          <button class="btnPrev pagination-btn" disabled>
            <i class="fas fa-chevron-left"></i> Sebelumnya
          </button>

          <div class="pagination-info">
            Halaman <span id="currentPage">1</span> dari <span id="totalPages">1</span>
          </div>

          <button class="btnNext pagination-btn">
            Selanjutnya <i class="fas fa-chevron-right"></i>
          </button>
        </div>

      </div>

      <!-- Tampilan Timeline -->
      <div class="card-body timeline-view" id="timelineView" style="display: none;">
        <div class="timeline-container" id="timelineContainer">

          <?php foreach ($timeline as $item): ?>
            <div class="timeline-item selesai">
              <div class="timeline-content">

                <div class="timeline-header">
                  <div>
                    <div class="timeline-title"><?= $item->kode_alat ?></div>
                    <div class="timeline-subtitle">
                      <?= $item->nama_peminjam ?> • <?= date('d M Y', strtotime($item->tanggal_kembali)) ?>
                    </div>
                  </div>
                  <span class="timeline-status status-selesai">
                    Riwayat
                  </span>
                </div>

                <div class="timeline-body">
                  <div class="timeline-info">
                    <span class="timeline-label">Kode Peminjaman</span>
                    <span class="timeline-value"><?= $item->kode_alat ?></span>
                  </div>

                  <div class="timeline-info">
                    <span class="timeline-label">Total Alat</span>
                    <span class="timeline-value"><?= $item->jumlah ?></span>
                  </div>

                  <div class="timeline-info">
                    <span class="timeline-label">Kondisi</span>
                    <span class="timeline-value"><?= $item->kondisi_awal ?> -> <?= $item->kondisi_akhir ?></span>
                  </div>

                  <div class="timeline-info">
                    <span class="timeline-label">Total Denda</span>
                    <span class="timeline-value denda-amount denda-medium">
                      Rp <?= number_format($item->total_denda, 0, ',', '.') ?>
                    </span>
                  </div>
                </div>

                <div class="timeline-alat">
                  <strong>Alat:</strong> <?= $item->nama_alat ?> (<?= $item->jumlah ?>)
                </div>

                <div class="timeline-actions">
                  <button class="btn-action btn-detail">
                    <i class="fas fa-eye"></i> Detail
                  </button>

                  <button class="btn-action btn-success">
                    <i class="fas fa-receipt"></i> Bukti
                  </button>
                </div>

              </div>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </div>
  </div>
  </div>

  <div class="modal modal-lg" id="modalDetailPengembalian">
    <div class="modal-content">
      <div class="modal-header">
        <h3 id="detailTitle">Detail Pengembalian: <?= $item->kode_alat ?></h3>
        <button class="modal-close" id="modalDetailClose">×</button>
      </div>
      <div class="modal-body">
        <div class="detail-container" id="detailContainer">
          <div class="detail-section">
            <h4><i class="fas fa-info-circle"></i> Informasi Umum</h4>
            <div class="detail-info-grid">
              <div class="detail-info-item">
                <span class="detail-label">Kode Pengembalian</span>
                <span class="detail-value"><?= $item->kode_alat ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Kode Peminjaman</span>
                <span class="detail-value"><?= $item->kode_alat ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Status</span>
                <span class="detail-value"><?= $item->status ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Tanggal Dibuat</span>
                <span class="detail-value"><?= $item->tanggal_pinjam ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Petugas Verifikasi</span>
                <span class="detail-value">Comming soon</span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Tanggal Verifikasi</span>
                <span class="detail-value"><?= $item->tanggal_kembali_real ?></span>
              </div>
            </div>
          </div>

          <div class="detail-section">
            <h4><i class="fas fa-user"></i> Informasi Peminjam</h4>
            <div class="detail-info-grid">
              <div class="detail-info-item">
                <span class="detail-label">Nama Peminjam</span>
                <span class="detail-value"><?= $item->nama_peminjam ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">ID/NIM</span>
                <span class="detail-value">comming soon</span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Tanggal Pinjam</span>
                <span class="detail-value"><?= $item->tanggal_pinjam ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Jatuh Tempo</span>
                <span class="detail-value">comming soon</span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Tanggal Pengembalian</span>
                <span class="detail-value"><?= $item->tanggal_kembali ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Keterlambatan</span>
                <span class="detail-value"><?= $item->hari_telat ?> hari</span>
              </div>
            </div>
          </div>

          <div class="detail-section">
            <h4><i class="fas fa-tools"></i> Alat yang Dikembalikan</h4>
            <table class="detail-alat-table">
              <thead>
                <tr>
                  <th>Nama Alat</th>
                  <th>Kode</th>
                  <th>Jumlah</th>
                  <th>Kondisi Sebelum</th>
                  <th>Kondisi Sesudah</th>
                  <th>Biaya Perbaikan</th>
                </tr>
              </thead>
              <tbody>

                <tr>
                  <td><?= $item->nama_alat ?></td>
                  <td><?= $item->kode_alat ?> </td>
                  <td><?= $item->jumlah ?> </td>
                  <td><?= $item->kondisi_awal ?> </td>
                  <td><?= $item->kondisi_akhir ?> </td>
                  <td>-</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="detail-section">
            <h4><i class="fas fa-calculator"></i> Perhitungan Denda</h4>
            <div class="detail-info-grid">
              <div class="detail-info-item">
                <span class="detail-label">Denda Keterlambatan</span>
                <span class="detail-value">Rp 0</span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Denda Kerusakan</span>
                <span class="detail-value">Rp 150.000</span>
              </div>
              <div class="detail-info-item total">
                <span class="detail-label">Total Denda</span>
                <span class="detail-value" style="color: #e74a3b; font-weight: 700;">Rp <?= number_format($item->total_denda, 0, ',', '.') ?></span>
              </div>
              <div class="detail-info-item">
                <span class="detail-label">Metode Pembayaran</span>
                <span class="detail-value">cash</span>
              </div>

            </div>
          </div>


          <div class="detail-section">
            <h4><i class="fas fa-sticky-note"></i> Catatan</h4>
            <div style="background-color: #f8f9fc; padding: 15px; border-radius: 6px; border: 1px solid #e3e6f0;">
              Multimeter mengalami goresan kecil di layar
            </div>
          </div>


          <div class="detail-actions">


            <button class="btn-secondary" onclick="closeDetailModal()">
              Tutup
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>


</main>


<div id="confirmOverlay" class="logout-overlay">
  <div class="logout-modal">

    <h4 id="modalTitle" style="margin-bottom:6px;font-weight:600;">
    </h4>

    <p id="modalText" style="font-size:13px;color:#555;margin-bottom:16px;">
    </p>

    <div style="display:flex;gap:10px;justify-content:center;">
      <button id="btnCancel"
        style="
          padding:8px 14px;
          border-radius:8px;
          border:1px solid #ccc;
          background:#fff;
          cursor:pointer;
        ">
        Batal
      </button>

      <a id="btnConfirm"
        href="#"
        style="
          padding:8px 14px;
          border-radius:8px;
          background:#f04438;
          color:#fff;
          text-decoration:none;
        ">
        Ya
      </a>
    </div>

  </div>
</div>
<!-- Footer -->
<?php $this->load->view('admin/layout/footer'); ?>
