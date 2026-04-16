<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">

    <!-- PAGE HEADER -->
    <div class="page-header with-actions">
      <div>
        <h1><i class="fas fa-file-alt"></i> Peminjaman Saya</h1>
        <p>Daftar peminjaman alat yang pernah dan sedang kamu ajukan</p>
      </div>
      <div class="page-actions">
        <button class="btn-primary" id="btnAjukanPeminjaman">
          <i class="fas fa-plus"></i> Ajukan Peminjaman
        </button>
      </div>
    </div>

    <!-- STAT RINGKAS USER -->
    <div class="stats-cards">
      <div class="card stat-card">
        <div class="card-icon warning">
          <i class="fas fa-clock"></i>
        </div>
        <div class="card-content">
          <h3>2</h3>
          <p>Menunggu</p>
        </div>
      </div>

      <div class="card stat-card">
        <div class="card-icon primary">
          <i class="fas fa-box"></i>
        </div>
        <div class="card-content">
          <h3>1</h3>
          <p>Dipinjam</p>
        </div>
      </div>

      <div class="card stat-card">
        <div class="card-icon success">
          <i class="fas fa-check-circle"></i>
        </div>
        <div class="card-content">
          <h3>5</h3>
          <p>Selesai</p>
        </div>
      </div>
    </div>

    <!-- FILTER SEDERHANA -->
    <div class="card filter-card">
      <div class="card-body">
        <div class="filter-controls">
          <div class="filter-group">
            <label>Status</label>
            <select class="select-filter">
              <option value="">Semua</option>
              <option value="pending">Menunggu</option>
              <option value="disetujui">Disetujui</option>
              <option value="aktif">Dipinjam</option>
              <option value="selesai">Selesai</option>
            </select>
          </div>

          <button class="btn-secondary">
            <i class="fas fa-filter"></i> Terapkan
          </button>
        </div>
      </div>
    </div>

    <!-- TABEL PEMINJAMAN USER -->
    <div class="card table-card">
      <div class="card-header">
        <h3>Riwayat Peminjaman</h3>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Alat</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>PMJ-001</td>
                <td>Proyektor Epson</td>
                <td>1</td>
                <td>12-01-2026</td>
                <td><span class="status-badge pending">Menunggu</span></td>
                <td>
                  <button class="btn-danger btn-sm">
                    <i class="fas fa-times"></i> Batalkan
                  </button>
                </td>
              </tr>

              <tr>
                <td>2</td>
                <td>PMJ-002</td>
                <td>Kamera DSLR</td>
                <td>1</td>
                <td>10-01-2026</td>
                <td><span class="status-badge success">Selesai</span></td>
                <td>
                  <button class="btn-info btn-sm">
                    <i class="fas fa-eye"></i> Detail
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
