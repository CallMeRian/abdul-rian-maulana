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
        <a href="<?= base_url('pengguna/create') ?>" class="btn-primary">
          + Tambah Pengguna
        </a>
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
                <th>No</th>
                <th>Nama</th>
                <th>Nama Pengguna</th>
                <th>Hak Akses</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($users as $u): ?>
                <tr>
                  <td><?= $no++ ?></td>

                  <td>
                    <div class="user-cell">
                      <img src="<?= base_url('assets/img/user.jpg') ?>" class="avatar">
                      <span class="user-name"><?= $u->nama ?></span>
                    </div>
                  </td>

                  <td><?= $u->username ?></td>

                  <td>
                    <span class="role-badge <?= $u->role ?>">
                      <?= ucfirst($u->role) ?>
                    </span>
                  </td>
                  <?php
                  $roles = [
                    'admin' => 'Admin',
                    'petugas' => 'Petugas',
                    'user' => 'Peminjam'
                  ];
                  ?>
                  <td>
                    <div class="action-buttons">
                      <a href="<?= base_url('pengguna/edit/' . $u->id) ?>" class="status-badge edit">
                        Edit
                      </a>

                      <a href="<?= base_url('/pengguna/delete/' . $u->id) ?>"
                        class="status-badge hapus"
                        onclick="return confirm('Yakin hapus user ini?')">
                        Hapus
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>

          </table>
        </div>
      </div>
    </div>

  </div>
</main>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
