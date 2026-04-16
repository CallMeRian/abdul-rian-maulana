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
        <h1>Mengelola Data Alat</h1>
        <p>Tambah alat baru</p>
      </div>
    </div>
    <!-- Filter dan Kontrol -->
    <div class="form-card ">
      <form method="post" action="<?= base_url('alat/store') ?>" enctype="multipart/form-data">
        <input type="text" name="nama_alat" placeholder="Nama Alat" required>

        <select name="kategori_id" required>
          <option value="">-- Pilih Kategori --</option>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= $k->id ?>">
              <?= $k->nama_kategori ?>
            </option>
          <?php endforeach ?>
        </select>

        <select name="kondisi" required>
          <option value="">-- Kondisi --</option>
          <option value="baik">Baik</option>
          <option value="rusakringan">Rusak Ringan</option>
          <option value="rusakberat">Rusak Berat</option>
          <option value="dalamperbaikan">Dalam Perbaikan</option>
        </select>


        <input type="text" name="lokasi" placeholder="Lokasi" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <input type="number" name="harga" class="form-control" placeholder="Harga Alat" required>

        <div class="from-group">
          <label>Gambar Alat</label>
          <input type="file" name="gambar" id="gambar" class="from-control">
        </div>

        <button type="submit" class="btn-primary">Simpan</button>
      </form>
    </div>



  </div>
</main>
<script src="<?= base_url('assets/js/script.js') ?>"></script>
