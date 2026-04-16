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
        <a href="#" class="btn-primary">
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
