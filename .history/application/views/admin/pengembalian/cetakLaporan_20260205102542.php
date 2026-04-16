<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <div class="content-area">




    <!-- PAGE HEADER -->
    <div class="page-header with-actions">
      <div>
        <h1>Cek Peminjaman</h1>
        <p>Data Peminjaman Peminjam</p>
      </div>
    </div>

    <!-- TABEL PEMINJAMAN USER -->
    <div class="card table-card">
      <div class="card-header ">
        <div class="form-card">
          <form method="post"
            action=" <?= base_url('loket/cek') ?>">
            <input type="text" name="kode" placeholder="Masukkan Kode" required>
            <button type="submit" class="btn-primary">Cek</button>
          </form>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>kode</th>
                <th>Nama </th>
                <th>alat</th>
                <th>jumlah</th>
                <th>status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (isset($peminjaman)): ?>
                <tr>
                  <td><?= $peminjaman->kode_peminjaman ?></td>
                  <td><?= $peminjaman->nama_peminjam ?></td>
                  <td><?= $peminjaman->nama_alat ?></td>
                  <td><?= $peminjaman->jumlah ?></td>
                  <td>
                    <span class="status-badge completed">
                      <?= ucfirst($peminjaman->status) ?>
                    </span>
                  </td>
                  <td>
                    <?php if ($peminjaman->status == 'approved'): ?>
                      <a href="<?= base_url('loket/proses/' . $peminjaman->id) ?>"
                        class="btn-primary">
                        Serahkan Alat
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php else: ?>
                <tr>
                  <td colspan="5" style="text-align:center;">
                    Silakan masukkan kode peminjaman
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>
    </div>

  </div>
</main>

<?php $this->load->view('admin/layout/footer'); ?>
