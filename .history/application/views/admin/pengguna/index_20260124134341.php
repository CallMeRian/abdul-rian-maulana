<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">
    <?php if ($this->session->flashdata('success')): ?>
      <div id="notif-success"
        style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('danger')): ?>
      <div class="  position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;">
        <?= $this->session->flashdata('danger') ?>
      </div>
    <?php endif; ?>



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

                  <td>
                    <div class="user-cell">
                      <img src="<?= base_url('assets/img/users/' . ($u->foto ?: 'default.png')) ?>" class="avatar">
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
                      <a href="<?= base_url('pengguna/edit/' . $u->id) ?>" class="status-badge edit">
                        Edit
                      </a>

                      <a href="<?= base_url('pengguna/delete/' . $u->id) ?>"
                        class="btn-delete"
                        data-url="<?= base_url('pengguna/delete/' . $u->id) ?>">
                        Hapus
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>

          </table>
          <!-- MODAL KONFIRMASI HAPUS (paste di sini) -->
          <div class="confirm-overlay" id="confirmOverlay">
            <div class="confirm-box">
              <h4>Hapus Pengguna?</h4>
              <p>Data yang dihapus tidak bisa dikembalikan.</p>

              <div class="confirm-actions">
                <button id="btnCancel">Batal</button>
                <a id="btnConfirm" href="#">Hapus</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<!-- TABEL HAPUS -->


<?php $this->load->view('admin/layout/footer'); ?>
<script>
  const overlay = document.getElementById('confirmOverlay');
  const btnConfirm = document.getElementById('btnConfirm');

  document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      btnConfirm.href = btn.dataset.url;
      overlay.style.display = 'flex';
    });
  });

  document.getElementById('btnCancel').onclick = () => {
    overlay.style.display = 'none';
  };
</script>
