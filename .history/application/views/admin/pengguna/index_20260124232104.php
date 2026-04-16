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
                    <?php if ($this->session->userdata('foto')): ?>
                      <img src="<?= base_url('assets/img/users/' . $this->session->userdata('foto')) ?>"
                        alt="Avatar" class="user-avatar-img">
                    <?php else: ?>
                      <div class="user-avatar-initial"
                        style="background: <?= avatarColor($this->session->userdata('nama')) ?>">
                        <?= getInitials($this->session->userdata('nama')) ?>
                      </div>
                    <?php endif; ?>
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
                        class="status-badge hapus btn-delete"
                        data-url="<?= base_url('pengguna/delete/' . $u->id) ?>">
                        Hapus
                      </a>

                    </div>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>

          </table>
          <div id="confirmOverlay"
            style="
       position: fixed;
       inset: 0;
       background: rgba(0,0,0,.4);
       display: none;
       align-items: center;
       justify-content: center;
       z-index: 9998;
     ">
            <div style="
       background: #fff;
       padding: 20px;
       border-radius: 12px;
       width: 300px;
       text-align: center;
       box-shadow: 0 20px 40px rgba(0,0,0,.2);
     ">
              <h4 style="margin-bottom:6px;font-weight:600;">
                Hapus Pengguna?
              </h4>
              <p style="font-size:13px;color:#555;margin-bottom:16px;">
                Data yang dihapus tidak bisa dikembalikan.
              </p>

              <div style="display:flex;gap:10px;justify-content:center;">
                <button id="btnCancel"
                  style="
                padding:8px 14px;
                border-radius:8px;
                border:1px solid #ccc;
                background:#fff;
                cursor:pointer;
              ">
                  Batal
                </button>

                <a id="btnConfirm"
                  href="#"
                  style="
           padding:8px 14px;
           border-radius:8px;
           background:#f04438;
           color:#fff;
           text-decoration:none;
         ">
                  Hapus
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</main>

<?php $this->load->view('admin/layout/footer'); ?>
