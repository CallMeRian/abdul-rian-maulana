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
                <th>No</th>
                <th>Peminjam</th>
                <th>Alat</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
              </tr>

            </thead>
            <tbody>
              <?php $no=1; foreach ($pengembalian as $p): ?>
  <tr>
    <td><?= $no++ ?></td>
    <td><?= $p->nama_user ?></td>
    <td><?= $p->nama_alat ?></td>
    <td><?= $p->tgl_kembali ?></td>
    <td><?= $p->status ?></td>
  </tr>
  <?php endforeach ?>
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
