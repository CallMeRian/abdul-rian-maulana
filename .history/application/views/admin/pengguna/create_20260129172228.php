<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>


  <div class="content-area" style="display: flex; gap: 30px;">
    <!-- Page Header -->
    <div class="page-header with-actions">
      <!-- <div>
        <h1>Mengelola Data Pengguna</h1>
        <p>Tambah akun baru beserta avatar</p>
      </div> -->
    </div>

    <div class="form-card">
      <div class="form-title">Tambah Pengguna</div>

      <!-- Avatar Preview -->
      <div class="avatar-wrapper">
        <img src="<?= base_url('assets/img/user.jpg') ?>" id="avatarPreview" alt="Avatar" class="avatar-img">
      </div>

      <form method="post" action="<?= base_url('pengguna/store') ?>" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <!-- Upload Avatar -->
        <div class="form-group">
          <label>Foto</label>
          <input type="file" name="foto" id="avatarInput" class="form-control">
        </div>


        <select name="role" required>
          <option value="">-- Pilih Role --</option>
          <option value="admin">Admin</option>
          <option value="petugas">Petugas</option>
          <option value="user">Peminjam</option>
        </select>

        <button type="submit" class="btn-primary">Simpan</button>
      </form>
    </div>
    <div class="form-card">
      <div class="form-title">Tambah Pengguna</div>

      <!-- Avatar Preview -->
      <div class="avatar-wrapper">
        <img src="<?= base_url('assets/img/user.jpg') ?>" id="avatarPreview" alt="Avatar" class="avatar-img">
      </div>

      <form method="post" action="<?= base_url('pengguna/store') ?>" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <!-- Upload Avatar -->
        <div class="form-group">
          <label>Foto</label>
          <input type="file" name="foto" id="avatarInput" class="form-control">
        </div>


        <select name="role" required>
          <option value="">-- Pilih Role --</option>
          <option value="admin">Admin</option>
          <option value="petugas">Petugas</option>
          <option value="user">Peminjam</option>
        </select>

        <button type="submit" class="btn-primary">Simpan</button>
      </form>
    </div>
  </div>

  <div class="content-area">

  </div>




</main>
<!-- footer -->
<!-- script -->
<?php $this->load->view('admin/layout/footer'); ?><!-- Script Preview Avatar -->
<script>
  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');

  avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        avatarPreview.src = e.target.result;
      }
      reader.readAsDataURL(file);
    }
  });
</script>
