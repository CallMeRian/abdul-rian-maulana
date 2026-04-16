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
        <h5 style="margin-left:20px ;">Tanggal Mulai</h5>
        <input type="date" name="tanggal_pinjam" required>
        <h5 style="margin-left:20px ;">Tanggal kembali</h5>
        <input type="date" name="tanggal_kembali" required>
        <h5 style="margin-left:20px ;">Jumlah barang</h5>

        <input type="number" name="jumlah" placeholder="Jumlah" required>

        <button style="text-align: center;" class="btn-primary">Ajukan</button>
      </form>

    </div>



  </div>
</main>
