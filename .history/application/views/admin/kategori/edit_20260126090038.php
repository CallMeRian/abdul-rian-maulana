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
        <h1> Mengelola Data Alat</h1>
        <p>Edit kategori alat</p>
      </div>
    </div>
    <div class="form-card">
      <div class="form-title">Edit Kategori alat</div>

      <form action="<?= base_url('kategori/update/' . $kategori->id) ?>" method="post">
        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori"
          value="<?= $kategori->nama_kategori ?>" required>
        <br><br>
        <button type="submit">Update</button>
      </form>


    </div>



  </div>

</main>
<!-- footer -->
<!-- script -->
<?php $this->load->view('admin/layout/footer'); ?>
