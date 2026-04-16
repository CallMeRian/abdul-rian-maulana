<?php
$role = $this->session->userdata('role');
?>

<aside class="sidebar">
  <div class="logo">
    <i class="fas fa-user"></i>
    <h2><?= $this->session->userdata('nama') ?></h2>
  </div>

  <nav class="sidebar-nav">
    <ul>
      <!-- DASHBOARD (Semua Role) -->
      <li class="<?= ($active ?? '') == 'dashboard' ? 'active' : '' ?>">
        <a href="<?= base_url('dashboard') ?>">
          <i class="fas fa-home"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <?php if ($role == 'admin'): ?>
        <!-- MASTER DATA (Hanya Admin) -->
        <li class="dropdown <?= in_array(($active ?? ''), ['pengguna', 'alat', 'kategori']) ? 'open' : '' ?>">
          <a href="#">
            <div class="menu-left">
              <i class="fas fa-database"></i>
              <span>Master Data</span>
            </div>
            <i class="fas fa-chevron-down arrow"></i>
          </a>
          <ul class="submenu">
            <li class="<?= ($active ?? '') == 'pengguna' ? 'active' : '' ?>">
              <a href="<?= base_url('pengguna') ?>"><i class="fas fa-users"></i> Pengguna</a>
            </li>
            <li class="<?= ($active ?? '') == 'alat' ? 'active' : '' ?>">
              <a href="<?= base_url('alat') ?>"><i class="fas fa-tools"></i> Data Alat</a>
            </li>
            <li class="<?= ($active ?? '') == 'kategori' ? 'active' : '' ?>">
              <a href="<?= base_url('kategori') ?>"><i class="fas fa-tags"></i> Kategori Alat</a>
            </li>
          </ul>
        </li>

        <li class="dropdown <?= in_array(($active ?? ''), ['peminjaman', 'persetujuan']) ? 'open' : '' ?>">
          <a href="#">
            <div class="menu-left">
              <i class="fas fa-exchange-alt"></i>
              <span>Transaksi</span>
            </div>
            <i class="fas fa-chevron-down arrow"></i>
          </a>
          <ul class="submenu">
            <?php if ($role == 'admin'): ?>
              <li class="<?= ($active ?? '') == 'peminjaman' ? 'active' : '' ?>">
                <a href="<?= base_url('peminjaman') ?>"><i class="fas fa-check-circle"></i> Persetujuan</a>
              </li>

              <li class="<?= ($active ?? '') == 'Aktivitas' ? 'active' : '' ?>">
                <a href="<?= base_url('Aktivitas') ?>">
                  <i class="fas fa-chart-line"></i>
                  <span>Aktivitas Log</span>
                </a>
              </li>
            <?php endif; ?>



          </ul>
        </li>

      <?php endif; ?>

      <!-- UNTUK PEMINJAM (User) -->
      <?php if ($role == 'user'): ?>
        <!-- DAFTAR ALAT -->
        <li class="<?= ($active ?? '') == 'daftaralat' ? 'active' : '' ?>">
          <a href="<?= base_url('user/daftaralat') ?>">
            <i class="fas fa-list"></i>
            <span>Daftar Alat</span>
          </a>
        </li>

        <!-- PINJAM ALAT -->
        <li class="<?= ($active ?? '') == 'peminjaman' ? 'active' : '' ?>">
          <a href="<?= base_url('peminjaman') ?>">
            <i class="fas fa-hand-holding"></i>
            <span>Ajukan Peminjaman</span>
          </a>
        </li>

        <!-- RIWAYAT PEMINJAMAN -->
        <li class="<?= ($active ?? '') == 'riwayat' ? 'active' : '' ?>">
          <a href="<?= base_url('riwayat') ?>">
            <i class="fas fa-history"></i>
            <span>Riwayat Saya</span>
          </a>
        </li>



      <?php endif; ?>

      <?php if ($role == 'petugas'): ?>

        <li class="<?= ($active ?? '') == 'loket_ambil' ? 'active' : '' ?>">
          <a href="<?= base_url('loket') ?>">
            <i class="fas fa-qrcode"></i>
            <span>Ambil Alat</span>
          </a>
        </li>

        <li class="<?= ($active ?? '') == 'pengembalian' ? 'active' : '' ?>">
          <a href="<?= base_url('pengembalian') ?>">
            <i class="fas fa-undo-alt"></i>
            <span>Pengembalian</span>
          </a>
        </li>

        <li class="<?= ($active ?? '') == 'laporan' ? 'active' : '' ?>">
          <a href="<?= base_url('laporan') ?>">
            <i class="fas fa-undo-alt"></i>
            <span>laporan</span>
          </a>
        </li>

      <?php endif; ?>


      <!-- PENGATURAN PROFIL (Semua Role) -->
      <li class="<?= ($active ?? '') == 'pengaturan' ? 'active' : '' ?>">
        <a href="<?= base_url('pengaturan') ?>">
          <i class="fas fa-cog"></i>
          <span>Pengaturan</span>
        </a>
      </li>
    </ul>
  </nav>

  <!-- FOOTER USER -->
  <div class="sidebar-footer">
    <div class="user-icon">
      <?php if ($this->session->userdata('foto')): ?>
        <img src="<?= base_url('assets/img/users/' . $this->session->userdata('foto')) ?>"
          alt="Avatar"
          class="user-avatar-img">
      <?php else: ?>
        <div class="user-avatar-initial"
          style="background: <?= avatarColor($this->session->userdata('nama') ?? 'User') ?>">
          <?= getInitials($this->session->userdata('nama') ?? 'U') ?>
        </div>
      <?php endif; ?>
      <div class="user-text">
        <h4><?= $this->session->userdata('nama') ?? 'User' ?></h4>
        <p><?= ucfirst($role) ?></p>
      </div>
    </div>
    <a href="<?= base_url('auth/logout') ?>"
      class="logout-btn btn-logout"
      data-url="<?= base_url('auth/logout') ?>">
      <i class="fas fa-sign-out-alt"></i>
    </a>
  </div>
</aside>

<!-- Modal Logout (sama seperti sebelumnya) -->
<div id="logoutOverlay" class="logout-overlay">
  <div class="logout-modal">
    <h4 style="margin-bottom:6px;font-weight:600;">
      Keluar dari aplikasi?
    </h4>
    <p style="font-size:13px;color:#555;margin-bottom:16px;">
      Anda akan logout dari sesi ini.
    </p>

    <div style="display:flex;gap:10px;justify-content:center;">
      <button id="btnLogoutCancel"
        style="
          padding:8px 14px;
          border-radius:8px;
          border:1px solid #ccc;
          background:#fff;
          cursor:pointer;
        ">
        Batal
      </button>

      <a id="btnLogoutConfirm"
        href="#"
        style="
          padding:8px 14px;
          border-radius:8px;
          background:#f04438;
          color:#fff;
          text-decoration:none;
        ">
        Logout
      </a>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.sidebar-nav .dropdown > a').forEach(item => {
    item.addEventListener('click', e => {
      e.preventDefault();
      item.parentElement.classList.toggle('open');
    });
  });
</script>

<!-- SCRIPT LOGOUT -->
<script>
  const logoutOverlay = document.getElementById('logoutOverlay');
  const btnLogoutConfirm = document.getElementById('btnLogoutConfirm');
  const btnLogoutCancel = document.getElementById('btnLogoutCancel');

  document.querySelectorAll('.btn-logout').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      btnLogoutConfirm.href = btn.dataset.url;
      logoutOverlay.style.display = 'flex';
    });
  });

  btnLogoutCancel.onclick = () => {
    logoutOverlay.style.display = 'none';
  };
</script>
