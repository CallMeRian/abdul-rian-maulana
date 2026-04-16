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
        <h5 style="margin-left:20px ;">peminjam</h5>
        <select name="user_id" required>
          <option value="">-- Peminjam --</option>
          <?php foreach ($user as $u): ?>
            <option value="<?= $u->id ?>"><?= $u->nama ?></option>
          <?php endforeach ?>
        </select>
        <h5 style="margin-left:20px ;">alat</h5>
        <select name="alat_id" required>
          <option value="">-- Alat --</option>
          <?php foreach ($alat as $a): ?>
            <option value="<?= $a->id ?>">
              <?= $a->nama_alat ?> (stok: <?= $a->stok ?>)
            </option>
          <?php endforeach ?>
        </select>
        <h5 style="margin-left:20px;">Kondisi Alat</h5>
        <select name="kondisi" required>
          <option value="">-- Pilih Kondisi --</option>
          <option value="baik">Baik</option>
          <option value="rusak ringan">Rusak Ringan</option>
          <option value="rusak berat">Rusak Berat</option>
        </select>

        <h5 style="margin-left:20px;">Tanggal Mulai</h5>
        <input type="date" name="tanggal_pinjam" required
          value="<?= date('Y-m-d') ?>">

        <h5 style="margin-left:20px;">Tanggal Kembali</h5>
        <input type="date" name="tanggal_kembali" required
          value="<?= date('Y-m-d') ?>">


        <input type="number" name="jumlah" placeholder="Jumlah" required>

        <button class="btn-primary">Ajukan</button>
      </form>

    </div>



  </div>
</main>
