<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">

    <div class="page-header">
      <h1>Tambah Pengguna</h1>
      <p>Form pendaftaran akun baru</p>
    </div>

    <div class="card">
      <form action="<?= base_url('admin/pengguna/store') ?>" method="post">

        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" required>
        </div>

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>

        <div class="form-group">
          <label>Role</label>
          <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="petugas">Petugas</option>
            <option value="peminjam">Peminjam</option>
          </select>
        </div>

        <button type="submit" class="btn-primary">
          Simpan
        </button>

        <a href="<?= base_url('admin/pengguna') ?>" class="btn-secondary">
          Kembali
        </a>

      </form>
    </div>

  </div>
</main>
