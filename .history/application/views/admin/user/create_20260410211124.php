<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- Content Area -->
  <div class="content-area">
    <?php if ($this->session->flashdata('error')): ?>
      <div
        id="notif-success"
        style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #fef3f2;
                color: #262424;

                gap: 7px;
                display: flex;
                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #f04438 ;

                z-index: 9999;">
        <i class="fas fa-circle-xmark" style="color:#f04438;font-size:18px;"></i>
        <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>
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
        <select name="alat_id" required>
          <option value="">-- Pilih Alat --</option>
          <?php foreach ($alat as $a): ?>
            <option value="<?= $a->id ?>">
              <?= $a->nama_alat ?> (stok: <?= $a->stok ?>)
            </option>
          <?php endforeach; ?>
        </select>

        <h5>Jumlah</h5>
        <input type="number" name="jumlah" min="1" required>

        <h5>Kondisi Awal</h5>
        <select name="kondisi_awal" required>
          <option value="baik">Baik</option>
          <option value="ringan">Ringan</option>
          <option value="sedang">Sedang</option>
          <option value="berat">Berat</option>
        </select>

        <h5>Tanggal Pinjam</h5>
        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>

        <h5>Tanggal Kembali</h5>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit" class="btn-primary">Ajukan</button>
      </form>



    </div>
    <div class="form-card ">
      <form method="post" action="<?= base_url('peminjaman/store') ?>">

        <h5>Pilih Alat</h5>
        <select name="alat_id" required>
          <option value="">-- Pilih Alat --</option>
          <?php foreach ($alat as $a): ?>
            <option value="<?= $a->id ?>">
              <?= $a->nama_alat ?> (stok: <?= $a->stok ?>)
            </option>
          <?php endforeach; ?>
        </select>

        <h5>Jumlah</h5>
        <input type="number" name="jumlah" min="1" required>

        <h5>Kondisi Awal</h5>
        <select name="kondisi_awal" required>
          <option value="baik">Baik</option>
          <option value="ringan">Ringan</option>
          <option value="sedang">Sedang</option>
          <option value="berat">Berat</option>
        </select>

        <h5>Tanggal Pinjam</h5>
        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>

        <h5>Tanggal Kembali</h5>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit" class="btn-primary">Ajukan</button>
      </form>



    </div>



  </div>
</main>
<?php $this->load->view('admin/layout/footer'); ?>
