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
      <div class="page-actions">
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

        <?php if ($this->session->flashdata('error')): ?>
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
            <?= $this->session->flashdata('error') ?>
          </div>
        <?php endif; ?>

      </div>
    </div>

    <!-- TABEL PEMINJAMAN USER -->
    <div class="card table-card">
      <div class="card-header ">
        <div class="form-card">
          <form method="post"
            action=" <?= base_url('loket/cek') ?>">
            <input type="text" id="barcodeInput" placeholder="scan barcode.." autofocus>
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
                <th>gambar</th>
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
                  <td>
                    <div class="alat-image">
                      <img src="<?= base_url('./assets/img/alat/' . $peminjaman->gambar) ?>" alt=""
                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                    </div>
                  </td>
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
                        class="btn-primary btn-confirm"
                        data-title="Serahkan Alat?"
                        data-text="Dengan Ini Alat Akan Diberikan Terhadap Sipeminjam, pastikan transaksi sudah terpenuhi!"
                        data-url="<?= base_url('loket/proses/' . $peminjaman->id) ?>">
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

<div id="confirmOverlay" class="logout-overlay">
  <div class="logout-modal">

    <h4 id="modalTitle" style="margin-bottom:6px;font-weight:600;">
    </h4>

    <p id="modalText" style="font-size:13px;color:#555;margin-bottom:16px;">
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
        Ya
      </a>
    </div>

  </div>
</div>

<script>
  document.getElementById("barcodeInput").addEventListener("change", function() {
    let code = this.value;
    window.location.herf = "<?= base_url('loket/proses_scan/') ?>" + kode;
  });
</script>

<?php $this->load->view('admin/layout/footer'); ?>
