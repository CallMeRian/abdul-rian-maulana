test
<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">

    <!-- PAGE HEADER -->
    <div class="page-header with-actions">
      <div>
        <h1>Riwayat Saya</h1>
        <p>Data</p>
      </div>

    </div>

    <!-- TABEL PEMINJAMAN USER -->
    <div class="card table-card">
      <div class="card-header">
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="tableAlat">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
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
