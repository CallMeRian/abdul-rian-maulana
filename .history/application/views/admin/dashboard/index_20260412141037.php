<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>


  <!-- Content Area -->
  <?php if ($this->session->userdata('role') == 'admin'): ?>
    <div class="content-area">
      <!-- Page Title -->
      <div class="page-header">
        <h1>Dashboard</h1>
        <p>Web Dev || <?= $this->session->userdata('nama') ?>.</p>
      </div>

      <!-- Stats Cards -->
      <div class="stats-cards">
        <div class="card stat-card">
          <div class="card-icon primary">
            <i class="fas fa-users"></i>
          </div>
          <div class="card-content">
            <h3><?= $total_user ?></h3>
            <p>Total Pengguna</p>
            <span class="stat-change positive">
              <i class="fas fa-arrow-up"></i> 12.5%
            </span>
          </div>
        </div>

        <div class="card stat-card">
          <div class="card-icon success">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="card-content">
            <h3><?= $peminjaman_hari_ini ?></h3>
            <p>Peminjaman Hari Ini</p>
            <span class="stat-change positive">
              <i class="fas fa-arrow-up"></i> 5.2%
            </span>
          </div>
        </div>

        <div class="card stat-card">
          <div class="card-icon warning">
            <i class="fas fa-dollar-sign"></i>
          </div>
          <div class="card-content">
            <h3>Rp <?= number_format($total_denda, 0, ',', '.') ?></h3>
            <p>Pendapatan Denda</p>
            <span class="stat-change negative">
              <i class="fas fa-arrow-down"></i> 2.1%
            </span>
          </div>
        </div>

      </div>

      <!-- Charts and Tables Section -->
      <div class="content-grid">

        <!-- Recent Orders -->
        <div class="card table-card">
          <div class="card-header">
            <h3>Peminjaman Terbaru</h3>
            <a href="#" class="view-all">Lihat Semua</a>
          </div>
          <div class="card-body table-responsive">
            <table>
              <thead>
                <tr>
                  <th>ID Peminjam</th>
                  <th>Nama</th>
                  <th>Tanggal</th>
                  <th>Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($latest_peminjaman as $p): ?>
                  <tr>
                    <td><?= $p->kode_peminjaman ?></td>
                    <td><?= $p->nama ?></td>
                    <td><?= $p->tanggal_pinjam ?></td>
                    <td><?= $p->jumlah ?></td>
                    <td><span class="status-badge completed"><?= $p->status ?></span></td>
                  </tr>
              </tbody>
            <?php endforeach; ?>
            </table>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="card activity-card">
          <div class="card-header">
            <h3>Aktivitas Terkini</h3>
          </div>
          <div class="card-body">
            <div class="activity-list">

              <?php if (empty($log_aktivitas)): ?>
                <p style="text-align:center;color:#999">Belum ada aktivitas</p>
              <?php endif; ?>

              <?php foreach ($log_aktivitas as $a): ?>

                <?php
                // mapping warna & icon
                $icon = 'fa-info-circle';
                $color = 'info';

                if ($a->level === 'info') {
                  $icon = 'fa-check-circle';
                  $color = 'success';
                } elseif ($a->level === 'warning') {
                  $icon = 'fa-exclamation-triangle';
                  $color = 'warning';
                } elseif ($a->level === 'danger') {
                  $icon = 'fa-times-circle';
                  $color = 'danger';
                }
                ?>

                <div class="activity-item">
                  <div class="activity-icon <?= $color ?>">
                    <i class="fas <?= $icon ?>"></i>
                  </div>
                  <div class="activity-content">
                    <p><?= $a->message ?></p>
                    <span class="activity-time">
                      <?= timespan(strtotime($a->created_at), time()) ?> yang lalu
                    </span>
                  </div>
                </div>

              <?php endforeach; ?>

            </div>

          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>



  <!-- Content Area -->
  <?php if ($this->session->userdata('role') == 'petugas'): ?>
    <div class="content-area">
      <!-- Page Title -->
      <div class="page-header">
        <h1>Dashboard</h1>
        <p>Halo, Selamat Datang <?= $this->session->flashdata('nama') ?>👋. </p>
        <p>Pantau, verifikasi, dan kelola seluruh aktivitas peminjaman alat.</p>
      </div>


      <!-- Stats Cards untuk Ringkasan Pengembalian -->
      <div class="stats-cards">
        <div class="card stat-card">
          <div class="card-icon primary">
            <i class="fas fa-clock"></i>
          </div>
          <div class="card-content">
            <h3><?= $totalMenunggu ?></h3>
            <p>Menunggu Verifikasi</p>
          </div>
        </div>

        <div class="card stat-card">
          <div class="card-icon success">
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="card-content">
            <h3><?= $totalDikembalikan ?></h3>
            <p>Telah Dikembalikan</p>
          </div>
        </div>

        <div class="card stat-card">
          <div class="card-icon warning">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="card-content">
            <h3><?= $totalTerlambat ?></h3>
            <p>Pengembalian Terlambat</p>
          </div>
        </div>

        <div class="card stat-card">
          <div class="card-icon danger">
            <i class="fas fa-times-circle"></i>
          </div>
          <div class="card-content">
            <h3><?= $totalRusak ?></h3>
            <p>Alat Rusak</p>
          </div>
        </div>
      </div>

      <!-- Charts and Tables Section -->
      <div class="content-grid">

      </div>
    </div>
  <?php endif; ?>


  <!-- Content Area -->
  <?php if ($this->session->userdata('role') == 'user'): ?>
    <div class="content-area">


      <?php if ($this->session->flashdata('show_guide')): ?>
        <div id="guideOverlay" class="guide-overlay"></div>

        <div id="guideDrawer" class="guide-drawer">

          <div class="guide-header">
            <h3>👋 Selamat Datang</h3>
            <button id="closeGuide">&times;</button>
          </div>

          <div class="guide-body">
            <p>Berikut cara menggunakan sistem:</p>

            <ul class="guide-list">
              <li><span>1</span> Klik menu <b>Ajukan Peminjaman</b> lalu isi form</li>
              <li><span>2</span> Tunggu persetujuan admin (cek di notifikasi)</li>
              <li><span>3</span> Ambil alat ke petugas jika sudah disetujui</li>
              <li><span>4</span> Kembalikan alat tepat waktu</li>
            </ul>
          </div>

          <div class="guide-footer">
            <button id="btnCloseGuide" class="btn-primary">Mengerti</button>
          </div>

        </div>
      <?php endif; ?>


      <!-- Page Title -->
      <div class="page-header">
        <h1>Dashboard</h1>
        <p>Halo, Selamat Datang <?= $this->session->userdata('nama') ?>👋. </p>
      </div>


      <div class="stats-cards">
        <!-- Sedang Dipinjam -->
        <div class="card stat-card">
          <div class="card-icon primary">
            <i class="fas fa-box-open"></i>
          </div>
          <div class="card-content">
            <h3><?= $total_dipinjam ?></h3>
            <p>Sedang Dipinjam</p>
          </div>
        </div>

        <!-- Menunggu -->
        <div class="card stat-card">
          <div class="card-icon warning">
            <i class="fas fa-clock"></i>
          </div>
          <div class="card-content">
            <h3><?= $total_menunggu ?></h3>
            <p>Menunggu Persetujuan</p>
          </div>
        </div>

        <!-- Terlambat -->
        <div class="card stat-card">
          <div class="card-icon danger">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="card-content">
            <h3><?= $total_terlambat ?></h3>
            <p>Terlambat</p>
          </div>
        </div>

        <!-- Riwayat -->
        <div class="card stat-card">
          <div class="card-icon success">
            <i class="fas fa-check-circle"></i>
          </div>
          <div class="card-content">
            <h3><?= $total_selesai ?></h3>
            <p>Riwayat Selesai</p>
          </div>
        </div>

        <!-- Total Denda -->
        <div class="card quick-stat-card">
          <div class="card-header">
            <h4><i class="fas fa-money-bill-wave"></i> Total Denda</h4>
          </div>
          <div class="card-body">
            <div class="quick-stat-value">
              <h3>Rp <?= number_format($total_denda, 0, ',', '.') ?></h3>
              <p class="text-muted">Riwayat</p>
            </div>
          </div>
        </div>

      </div>



      <!-- Charts and Tables Section -->
      <div class="content-grid">
        <!-- Recent Orders -->
        <div class="card table-card">
          <div class="card-header">
            <h3>Riwayat Pengembalian</h3>
            <a href="#" class="view-all">Lihat Semua</a>
          </div>
          <div class="card-body">
            <table>
              <thead>
                <tr>
                  <th>Nama Alat</th>
                  <th>Tanggal Kembali</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($riwayat)): ?>
                  <tr>
                    <td colspan="3" style="text-align:center;">Belum ada pengembalian</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($riwayat as $r): ?>
                    <tr>
                      <td><?= $r->nama_alat ?></td>
                      <td><?= date('d M Y', strtotime($r->tanggal_kembali_real)) ?></td>
                      <td>
                        <span class="status-badge completed">Selesai</span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- script -->
  <script>
    const baseUrl = "<?= base_url(); ?>";
  </script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {

      const drawer = document.getElementById("guideDrawer");
      const overlay = document.getElementById("guideOverlay");

      if (drawer) {
        setTimeout(() => {
          drawer.classList.add("show");
        }, 200);
      }

      function closeGuide() {
        drawer.classList.remove("show");

        setTimeout(() => {
          drawer.style.display = "none";
          overlay.style.display = "none";
        }, 300);

        fetch("<?= base_url('close-guide') ?>");
      }

      document.getElementById("btnCloseGuide")?.addEventListener("click", closeGuide);
      document.getElementById("closeGuide")?.addEventListener("click", closeGuide);
      overlay?.addEventListener("click", closeGuide);

    });
  </script>
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
