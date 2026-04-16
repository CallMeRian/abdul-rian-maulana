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
        <p>Edit alat baru</p>
      </div>
    </div>
    <!-- Filter dan Kontrol -->
    <div class="form-card ">
      <form method="post" action="<?= base_url('alat/update/' . $alat->id) ?>">

        <div class="img-alat">
          <label>gambar saat ini</label>
          <img src="<?= base_url('/assets/img/alat/' . $alat->gambar) ?>" alt="">
        </div>

        <label>nama alat</label>
        <input type="text"
          name="nama_alat"
          value="<?= $alat->nama_alat ?>"
          placeholder="Nama Alat"
          required>

        <label>kondisi alat</label>
        <select name="kondisi" required>
          <option value="">-- Kondisi --</option>
          <option value="baik" <?= $alat->kondisi == 'baik' ? 'selected' : '' ?>>Baik</option>
          <option value="rusakringan" <?= $alat->kondisi == 'rusakringan' ? 'selected' : '' ?>>Rusak Ringan</option>
          <option value="rusakberat" <?= $alat->kondisi == 'rusakberat' ? 'selected' : '' ?>>Rusak Berat</option>
          <option value="dalamperbaikan" <?= $alat->kondisi == 'dalamperbaikan' ? 'selected' : '' ?>>Dalam Perbaikan</option>
        </select>

        <label>lokasi</label>
        <input type="text"
          name="lokasi"
          value="<?= $alat->lokasi ?>"
          placeholder="Lokasi"
          required>

        <label>stok alat</label>
        <input type="number"
          name="stok"
          value="<?= $alat->stok ?>"
          placeholder="Stok"
          required>

        <label>ganti gambar</label>
        <input type="file" name="gambar">

        <button type="submit" class="alat-btn-primary">
          Update
        </button>

      </form>
    </div>



  </div>
</main>
