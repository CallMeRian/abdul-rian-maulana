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

    </div>

    <!-- TABEL PEMINJAMAN USER -->
    <div class="card table-card">
      <div class="card-header">
        <h3>Data Tesedia Saat ini</h3>
        <a href="<?= base_url('user/create') ?>" class="btn-primary" id="btnTambahAlat">
          <i class="fas fa-plus"></i> Ajukan Peminjaman
        </a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="tableAlat">
            <thead>
              <tr>
                <th style="text-align:center">No</th>
                <th style="text-align:center">Gambar</th>
                <th style="text-align:center">Nama Alat</th>
                <th style="text-align:center">Kategori</th>
                <th style="text-align:center">Kode</th>
                <th style="text-align:center">Kondisi</th>
                <th style="text-align:center">Harga</th>
                <th style="text-align:center">Lokasi</th>
                <th style="text-align:center">Stok</th>
              </tr>
            </thead>
            <tbody id="alatTable">
              <?php $no = 1;
              foreach ($alat as $a): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <div class="alat-image">
                      <img src="<?= base_url('./assets/img/alat/' . $a->gambar) ?>" alt=""
                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                    </div>
                  </td>
                  <td class="nama-alat"><?= $a->nama_alat ?></td>
                  <td><?= $a->nama_kategori ?></td>
                  <td><?= $a->kode_alat ?></td>
                  <td class="alat-status"><?= ucfirst($a->kondisi) ?></td>
                  <td class="harga"><?= $a->harga ?></td>
                  <td class="lokasi-alat"><?= $a->lokasi ?></td>
                  <td class="stok-alat"><?= $a->stok ?></td>

        </div>
        </tr>
      <?php endforeach ?>
      </tbody>
      </table>
      </div>
    </div>

  </div>
</main>

<?php $this->load->view('admin/layout/footer'); ?>
