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


    <!-- Quick Stats -->
    <div class="quick-stats-grid">
      <div class="card quick-stat-card">
        <div class="card-header">
          <h4><i class="fas fa-money-bill-wave"></i> Total Denda</h4>
        </div>
        <div class="card-body">
          <div class="quick-stat-value">
            <h3>Rp 450.000</h3>
            <p class="stat-change positive">
              <i class="fas fa-arrow-up"></i> 12% dari bulan lalu
            </p>
          </div>
        </div>
      </div>

      <div class="card quick-stat-card">
        <div class="card-header">
          <h4><i class="fas fa-calendar-day"></i> Rata-rata Keterlambatan</h4>
        </div>
        <div class="card-body">
          <div class="quick-stat-value">
            <h3>2.4 hari</h3>
            <p class="stat-change negative">
              <i class="fas fa-arrow-down"></i> 0.6 hari lebih cepat
            </p>
          </div>
        </div>
      </div>

      <div class="card quick-stat-card">
        <div class="card-header">
          <h4><i class="fas fa-percentage"></i> Tingkat Kerusakan</h4>
        </div>
        <div class="card-body">
          <div class="quick-stat-value">
            <h3>4.2%</h3>
            <p class="stat-change positive">
              <i class="fas fa-arrow-down"></i> 1.8% lebih rendah
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filter dan Kontrol -->
    <div class="card filter-card">
      <div class="card-body">
        <div class="filter-controls">
          <div class="filter-group">
            <label for="filterStatus"><i class="fas fa-filter"></i> Filter Status</label>
            <select id="filterStatus" class="select-filter">
              <option value="">Semua Status</option>
              <option value="pending">Menunggu Verifikasi</option>
              <option value="verified">Terverifikasi</option>
              <option value="completed">Selesai</option>
              <option value="late">Terlambat</option>
              <option value="damaged">Ada Kerusakan</option>
              <option value="fined">Kena Denda</option>
            </select>
          </div>

          <div class="filter-group">
            <label for="filterTanggal"><i class="fas fa-calendar"></i> Filter Tanggal</label>
            <select id="filterTanggal" class="select-filter">
              <option value="">Semua Tanggal</option>
              <option value="hari-ini">Hari Ini</option>
              <option value="minggu-ini">Minggu Ini</option>
              <option value="bulan-ini">Bulan Ini</option>
              <option value="custom">Tanggal Custom</option>
            </select>
          </div>

          <div class="filter-group date-range-group" id="dateRangeGroup" style="display: none;">
            <label for="dateRange"><i class="fas fa-calendar-alt"></i> Rentang Tanggal</label>
            <input type="text" id="dateRange" class="date-range-input" placeholder="Pilih rentang tanggal">
          </div>

          <div class="filter-group">
            <label for="filterPetugas"><i class="fas fa-user-tie"></i> Petugas Verifikasi</label>
            <select id="filterPetugas" class="select-filter">
              <option value="">Semua Petugas</option>
              <option value="1">Admin 1</option>
              <option value="2">Admin 2</option>
              <option value="3">Petugas Gudang</option>
            </select>
          </div>

          <button class="btn-secondary" id="btnResetFilter">
            <i class="fas fa-redo"></i> Reset Filter
          </button>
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
