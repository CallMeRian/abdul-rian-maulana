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
        <a href="<?= base_url('admin/pengguna/create') ?>" class="btn-primary">
          + Tambah Pengguna
        </a>
      </div>
    </div>

    <!-- TABEL PEMINJAMAN USER -->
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

          <td>
            <div class="action-buttons">
              <a href="<?= base_url('admin/pengguna/edit/' . $u->id) ?>" class="status-badge edit">
                Edit
              </a>

              <a href="<?= base_url('admin/pengguna/delete/' . $u->id) ?>"
                class="status-badge hapus"
                onclick="return confirm('Yakin hapus user ini?')">
                Hapus
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>


  </div>
</main>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
