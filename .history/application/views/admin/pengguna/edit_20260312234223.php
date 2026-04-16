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
        <p>Kelola informasi alat, stok, kondisi, dan lokasi penyimpanan</p>
      </div>
    </div>
    <div class="form-card">
      <div class="form-title">Edit Pengguna</div>

      <!-- Avatar Preview -->
      <form method="post" action="<?= base_url('pengguna/update/' . $user->id) ?>" enctype="multipart/form-data">

        <div class="avatar-wrapper">
          <img src="<?= base_url('assets/img/users/' . ($user->foto ?: 'default.png')) ?>" id="avatarPreview" alt="Avatar" class="avatar-img">
        </div>

        <!-- Upload Foto -->
        <div class="form-group">
          <label>Ganti Foto (opsional)</label>
          <input type="file"
            name="foto"
            id="avatarInput"
            accept="image/*">
        </div>

        <input type="text" name="nama" value="<?= $user->nama ?>" required>
        <input type="text" name="username" value="<?= $user->username ?>" required>

        <input type="password" name="password" placeholder="Password baru (opsional)">

        <select name="role">
          <option value="admin" <?= $user->role == 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="petugas" <?= $user->role == 'petugas' ? 'selected' : '' ?>>Petugas</option>
          <option value="user" <?= $user->role == 'user' ? 'selected' : '' ?>>User</option>

        </select>

        <button type="submit">Update</button>
      </form>

    </div>



  </div>

</main>
<!-- footer -->
<!-- script -->

<!-- SCRIPT EDIT PENGGUNA -->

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

<?php $this->load->view('admin/layout/footer'); ?>
