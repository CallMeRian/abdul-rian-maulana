<aside class="sidebar">
  <div class="logo">
    <i class="fas fa-cube"></i>
    <h2>AdminPanel</h2>
  </div>

  <nav class="sidebar-nav">
    <ul>
      <li class="<?= ($active == 'dashboard') ? 'active' : '' ?>">
        <a href="<?= base_url('dashboard') ?>">
          <i class="fas fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <li class="<?= ($active == 'alat') ? 'active' : '' ?>">
        <a href="<?= base_url('alat') ?>">
          <i class="fas fa-shopping-cart"></i>
          <span>Kategori Alat</span>
        </a>
      </li>

      <li class="<?= ($active == 'peminjaman') ? 'active' : '' ?>">
        <a href="<?= base_url('peminjaman') ?>">
          <i class="fas fa-file-invoice-dollar"></i>
          <span>Data Peminjaman</span>
        </a>
      </li>

      <li class="<?= ($active == 'pengembalian') ? 'active' : '' ?>">
        <a href="<?= base_url('pengembalian') ?>">
          <i class="fas fa-chart-bar"></i>
          <span>Data Pengembalian</span>
        </a>
      </li>
    </ul>
  </nav>
</aside>
