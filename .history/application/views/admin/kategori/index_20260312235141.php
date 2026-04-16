<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>


  <!-- Content Area -->
  <div class="content-area">


    <?php if ($this->session->flashdata('success')): ?>
      <div
        id="notif-success"
        style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                gap: 7px;
                display: flex;
                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
        <i class="fas fa-circle-check" style="color:#12b76a; font-size:18px;"></i>
        <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif ?>

    <?php if ($this->session->flashdata('danger')): ?>
      <div
        id="notif-success"
        style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #fef3f2;
                color: #262424;

                gap: 7px;
                display: flex;
                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #f04438 ;

                z-index: 9999;">
        <i class="fas fa-circle-xmark" style="color:#f04438;font-size:18px;"></i>
        <?= $this->session->flashdata('danger') ?>
      </div>
    <?php endif; ?>
    <!-- Page Header dengan Tombol Aksi -->
    <div class="page-header with-actions">
      <div>
        <h1> Mengelola Kategori alat</h1>
        <p>Kelola kategori alat, stok, kondisi, dan lokasi penyimpanan</p>
      </div>
      <div class="page-actions">
        <a href="<?= base_url('kategori/create') ?>" class="btn-primary">
          + Tambah Kategori
        </a>
      </div>
    </div>



    <!-- Tabel Data Alat -->
    <div class="card table-card">
      <div class="card-header">
        <h3>Daftar Alat</h3>
        <div class="table-info">
          <span id="tableInfo">Menampilkan 0 dari 0 alat</span>
        </div>
      </div>
      <div class="card-body">
        <div class="card-body table-responsive">
          <table id="tableAlat">
            <thead>
              <tr>
                <th style="text-align:center">No</th>
                <th style="text-align:center">Nama kategori</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($kategori as $k): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $k->nama_kategori ?></td>
                  <td>
                    <div class="action-buttons">
                      <a href="<?= base_url('kategori/edit/' . $k->id) ?>" class="status-badge edit">
                        Edit
                      </a>

                      <a href="#"
                        class="status-badge hapus btn-delete"
                        data-title="Hapus Alat?"
                        data-text="Data yang dihapus tidak bisa dikembalikan."
                        data-url="<?= base_url('kategori/delete/' . $k->id) ?>">
                        Hapus
                      </a>

                    </div>

                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
          <button class="pagination-btn" id="btnPrev" disabled>
            <i class="fas fa-chevron-left"></i> Sebelumnya
          </button>
          <div class="pagination-info">
            Halaman <span id="currentPage">1</span> dari <span id="totalPages">1</span>
          </div>
          <button class="pagination-btn" id="btnNext">
            Selanjutnya <i class="fas fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</main>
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
    <h4 id="modalTitle" style="margin-bottom:6px;font-weight:600;">
      Hapus Alat?
    </h4>
    <p id="modalText" style="font-size:13px;color:#555;margin-bottom:16px;">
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
<!-- DELETE ALAT RELASI -->

<!-- footer -->
<!-- script -->
<?php $this->load->view('admin/layout/footer'); ?>
