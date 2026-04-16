<!-- MODAL REGISTER USER -->
<div class="modal-overlay" id="modalRegister">
  <div class="modal-card">
    <div class="modal-header">
      <h3>Tambah Pengguna</h3>
      <button class="modal-close" id="closeRegister">&times;</button>
    </div>

    <form action="<?= base_url('admin/user/store') ?>" method="post">
      <div class="modal-body">

        <div class="form-group">
          <label>Nama Lengkap</label>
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

      </div>

      <div class="modal-footer">
        <button type="button" class="btn-secondary" id="cancelRegister">Batal</button>
        <button type="submit" class="btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
