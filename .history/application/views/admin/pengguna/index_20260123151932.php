<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">

    <!-- PAGE HEADER -->
    <div class="page-header with-actions">
      <div>
        <h1>Daftar akun</h1>
        <p>Data akun pengguna</p>
      </div>
      <div class="page-actions">
        <div class="modal" id="modalRegister">
          <div class="modal-content">
            <div class="modal-header">
              <h3>Tambah Pengguna</h3>
              <span class="close-modal" id="closeModal">&times;</span>
            </div>

            <?php $this->load->view('admin/pengguna/register'); ?>
          </div>
        </div>

      </div>
    </div>

    <!-- TABEL PEMINJAMAN USER -->
    <div class="card table-card">
      <div class="card-header">
        <h3>akun saat ini</h3>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>Nama</th>
                <th>Nama Pengguna</th>
                <th>Hak Akses</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
              <tr>
                <td>
                  <div class="user-cell">
                    <img src="assets/img/user.jpg" class="avatar">
                    <span class="user-name">rian</span>
                  </div>
                </td>

                <td>RianStyleEngine</td>
                <td>Admin</td>
                <td>
                  <div class="action-buttons">
                    <span class="status-badge edit">Edit</span>
                    <span class="status-badge hapus">Hapus</span>
                  </div>
                </td>

              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>




<script src="<?= base_url('assets/js/script.js') ?>"></script>
<?php $this->load->view('admin/pengguna/register'); ?>
