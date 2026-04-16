<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">



    <!-- PAGE HEADER -->
    <div class="page-header with-actions">
      <div>
        <h1>Daftar Alat Yang Tersedia</h1>
        <p>Data Alat</p>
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
              <tr>
                <th style="text-align:center">No</th>
                <th style="text-align:center">Nama Alat</th>
                <th style="text-align:center">Kategori</th>
                <th style="text-align:center">Kode</th>
                <th style="text-align:center">Kondisi</th>
                <th style="text-align:center">Harga</th>
                <th style="text-align:center">Lokasi</th>
                <th style="text-align:center">Stok</th>
                <th style="text-align:center">Aksi</th>
              </tr>
              </tr>
            </thead>
            <tbody>

            </tbody>

          </table>


        </div>
      </div>
    </div>

  </div>
</main>

<?php $this->load->view('admin/layout/footer'); ?>
