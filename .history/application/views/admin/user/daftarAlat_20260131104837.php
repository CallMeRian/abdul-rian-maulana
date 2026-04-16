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
        <h3>Data saat ini</h3>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="tableAlat">
            <thead>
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
            </thead>
            <tbody id="alatTable">
              <?php $no = 1;
              foreach ($alat as $a): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td class="nama-alat"><?= $a->nama_alat ?></td>
                  <td><?= $a->nama_kategori ?></td>
                  <td><?= $a->kode_alat ?></td>
                  <td class="alat-status"><?= ucfirst($a->kondisi) ?></td>
                  <td class="harga"><?= $a->harga ?></td>
                  <td class="lokasi-alat"><?= $a->lokasi ?></td>
                  <td class="stok-alat"><?= $a->stok ?></td>
                  <td>
                    <div class=" action-buttons">
                      <a href="<?= base_url('alat/edit/' . $a->id) ?>" class="status-badge edit">Edit</a>

                      <a href="<?= base_url('alat/delete/' . $a->id) ?>"
                        class="status-badge hapus btn-delete"
                        data-url="<?= base_url('alat/delete/' . $a->id) ?>">
                        Hapus
                      </a>
                    </div>
                  </td>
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
