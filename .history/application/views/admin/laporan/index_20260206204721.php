<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">
    <h1>Cetak Laporan Aktivitas</h1>

    <form method="GET" action="<?= base_url('laporan/print') ?>" target="_blank">

      <label>Level</label>
      <select name="level">
        <option value="">Semua</option>
        <option value="info">Info</option>
        <option value="warning">Warning</option>
        <option value="error">Error</option>
      </select>

      <label>Modul</label>
      <select name="module">
        <option value="">Semua</option>
        <option value="auth">Auth</option>
        <option value="peminjaman">Peminjaman</option>
        <option value="pengembalian">Pengembalian</option>
      </select>

      <label>Dari</label>
      <input type="date" name="from">

      <label>Sampai</label>
      <input type="date" name="to">

      <br><br>

      <button class="btn-primary">
        <i class="fas fa-print"></i> Cetak Laporan
      </button>

    </form>
  </div>
</main>

<?php $this->load->view('admin/layout/footer'); ?>
