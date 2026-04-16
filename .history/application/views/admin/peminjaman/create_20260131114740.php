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
        <h1>Mengelola Data Peminjaman</h1>
        <p>Tambah peminjaman baru</p>
      </div>
    </div>
    <!-- Filter dan Kontrol -->
    <div class="form-card ">
      <form method="post" action="<?= base_url('peminjaman/store') ?>">
        <h5>Pilih Alat</h5>

        <?php foreach ($alat as $a): ?>
          <div style="margin-bottom:10px;">
            <input type="checkbox" name="alat_id[]" value="<?= $a->id ?>">

            <?= $a->nama_alat ?> (stok: <?= $a->stok ?>)

            <input type="number"
              name="jumlah[<?= $a->id ?>]"
              placeholder="Jumlah"
              min="1"
              style="width:80px">

            <select name="kondisi_awal[<?= $a->id ?>]">
              <option value="baik">Baik</option>
              <option value="rusakringan">Rusak Ringan</option>
              <option value="rusakberat">Rusak Berat</option>
            </select>
          </div>
        <?php endforeach; ?>

        <h5>Tanggal Pinjam</h5>
        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>

        <h5>Tanggal Kembali</h5>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit" class="btn-primary">Ajukan</button>
      </form>


    </div>



  </div>
</main>
