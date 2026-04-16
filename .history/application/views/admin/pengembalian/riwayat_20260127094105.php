<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- Content Area -->
  <div class="content-area">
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

      </div>
    </div>
    <!-- Tabel Data Pengembalian -->
    <div class="card table-card">
      <div class="card-header">
        <h3>Riwayat Pengembalian</h3>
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
          <table id="tablePengembalian">
            <thead>
              <tr>
                <th>No</th>
                <th>Alat</th>
                <th>Kode</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Aksi</th>
              </tr>

            </thead>
            <tbody id="tbodyPengembalian">
              <?php $no = 1;
              foreach ($peminjaman as $p): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $p->nama_alat ?></td>
                  <td><?= $p->kode_alat ?></td>
                  <td><?= $p->jumlah ?></td>
                  <td><?= $p->tanggal_pinjam ?></td>
                  <td>
                    <div class="action-buttons">
                      <a href="<?= base_url('pengembalian/kembalikan/' . $p->id) ?>"
                        class="status-badge processing">Kembalikan</a>

                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
          <button class="pagination-btn" id="btnPrev" disabled>
            <i class="fas fa-chevron-left"></i> Sebelumnya
          </button>
          <div class="pagination-info">
            Halaman <span id="currentPage">1</span> dari <span id="totalPages">1</span>
          </div>
          <button class="pagination-btn" id="btnNext">
            Selanjutnya <i class="fas fa-chevron-right"></i>
          </button>
        </div>
      </div>

      <!-- Tampilan Timeline -->
      <div class="card-body timeline-view" id="timelineView" style="display: none;">
        <div class="timeline-container" id="timelineContainer">
          <!-- Timeline akan dimuat via JavaScript -->
        </div>

        <!-- Pagination untuk timeline -->
        <div class="pagination">
          <button class="pagination-btn" id="btnPrevTimeline" disabled>
            <i class="fas fa-chevron-left"></i> Sebelumnya
          </button>
          <div class="pagination-info">
            Halaman <span id="currentPageTimeline">1</span> dari <span id="totalPagesTimeline">1</span>
          </div>
          <button class="pagination-btn" id="btnNextTimeline">
            Selanjutnya <i class="fas fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

</main>
<!-- Footer -->
<script src="<?= base_url('assets/js/script.js') ?>"></script>

<table class="table">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Peminjam</th>
      <th>Alat</th>
      <th>Jumlah</th>
      <th>Tgl Pinjam</th>
      <th>Tgl Kembali</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1;
    foreach ($riwayat as $r): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $r->nama ?></td>
        <td><?= $r->nama_alat ?></td>
        <td><?= $r->jumlah ?></td>
        <td><?= $r->tanggal_pinjam ?></td>
        <td><?= $r->tanggal_kembali ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
