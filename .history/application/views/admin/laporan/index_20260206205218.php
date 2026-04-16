<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">
    <h2>Cetak Laporan</h2>

    <form method="GET" action="<?= base_url('petugas/laporan/print') ?>" target="_blank">
      <label>Dari</label>
      <input type="date" name="from">

      <label>Sampai</label>
      <input type="date" name="to">

      <button class="btn-primary">
        <i class="fas fa-print"></i> Cetak
      </button>
    </form>

  </div>
</main>

<?php $this->load->view('admin/layout/footer'); ?>
