test
<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- Content Area -->
  <div class="content-area">
    <!-- Page Header -->
    <div class="page-header with-actions">
      <div>
        <h1>Mengelola Kategori Alat</h1>
        <p>Tambah Kategori alat baru</p>
      </div>
    </div>
    <!-- Filter dan Kontrol -->
    <div class="form-card ">
      <form action="<?= base_url('kategori/store') ?>" method="post">
        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori" required>
        <br><br>
        <button type="submit">Simpan</button>
      </form>

    </div>



  </div>
</main>

<!-- Footer -->
<script src="<?= base_url('assets/js/script.js') ?>"></script>
