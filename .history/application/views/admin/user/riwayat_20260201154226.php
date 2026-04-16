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
        <h3>Riwayat</h3>
        <div class="table-info">
          <span id="tableInfo">Menampilkan 0 dari 0 pengembalian</span>
          <div class="view-controls">
            <button class="view-control-btn active" data-view="table">
              <i class="fas fa-list"></i>
            </button>

            <button class="view-control-btn" data-view="timeline">
              <i class="fas fa-stream"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="card-body table-view" id="tableView">
        <div class="table-responsive">
          <table id="tableAlat">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Kondisi Akhir</th>
                <th>Denda</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($riwayat): ?>
                <?php foreach ($riwayat as $r): ?>
                  <tr>
                    <td><?= $r->kode_peminjaman ?></td>
                    <td><?= $r->nama_alat ?></td>
                    <td><?= $r->jumlah ?></td>
                    <td><?= $r->tanggal_pinjam ?></td>
                    <td><?= $r->tanggal_kembali ?? '-' ?></td>
                    <span class="status-badge ">
                      <td><?= $r->kondisi_akhir ?></td>
                    </span>
                    <td>
                      <?php $total_denda = (int) ($r->total_denda ?? 0); ?>

                      <?php if ($total_denda > 0): ?>
                        <span class="denda-amount denda-medium">
                          Rp <?= number_format($total_denda, 0, ',', '.') ?>
                        </span>
                      <?php else: ?>
                        <span class="denda-amount denda-null">
                          Tidak ada/belum selesai
                        </span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($r->status == 'pending'): ?>
                        <span class="badge status-badge pending">Pending</span>

                      <?php elseif ($r->status == 'approved'): ?>
                        <span class="badge status-badge completed">Disetujui</span>

                      <?php elseif ($r->status == 'on_loan'): ?>
                        <span class="badge status-badge processing">Dipinjam</span>

                      <?php elseif ($r->status == 'returned'): ?>
                        <span class="badge status-badge completed">Dikembalikan</span>

                      <?php else: ?>
                        <span class="badge status-badge rejected">
                          ditolak
                          <?= ucfirst($r->status) ?>
                        </span>
                      <?php endif; ?>

                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" align="center">Belum ada riwayat</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tampilan Timeline -->
      <div class="card-body timeline-view" id="timelineView" style="display:none;">
        <div class="timeline-container">
          <div class="timeline-item selesai">
            <div class="timeline-content">

              <div class="timeline-header">
                <div>
                  <div class="timeline-title"><?= $r->kode_peminjaman ?></div>
                  <div class="timeline-subtitle">
                    <?= $r->nama_alat ?> • <?= date('d M Y', strtotime($r->tanggal_pinjam)) ?>
                  </div>
                </div>
                <span class="timeline-status status-selesai">Riwayat </span>
              </div>

              <div class="timeline-body">
                <div class="timeline-info">
                  <span class="timeline-label">Kode Peminjaman</span>
                  <span class="timeline-value"><?= $r->kode_peminjaman ?></span>
                </div>

                <div class="timeline-info">
                  <span class="timeline-label">Total Alat</span>
                  <span class="timeline-value"><?= $r->jumlah ?></span>
                </div>

                <div class="timeline-info">
                  <span class="timeline-label">Kondisi</span>
                  <span class="timeline-value"><?= $r->kondisi_awal ?> -> <?= $r->kondisi_akhir ?></span>
                </div>

                <div class="timeline-info">
                  <span class="timeline-label">Total Denda</span>
                  <span class="timeline-value denda-amount denda-medium">
                    <td>
                      <?php $total_denda = (int) ($r->total_denda ?? 0); ?>

                      <?php if ($total_denda > 0): ?>
                        <span class="denda-amount denda-medium">
                          Rp <?= number_format($total_denda, 0, ',', '.') ?>
                        </span>
                      <?php else: ?>
                        <span class="denda-amount denda-null">
                          Tidak ada/belum selesai
                        </span>
                      <?php endif; ?>
                    </td>
                </div>
              </div>

              <div class="timeline-alat">
                <strong>Alat:</strong> <?= $r->nama_alat ?> (<?= $r->jumlah ?>)
              </div>

              <div class="timeline-actions">
                <button class="btn-action btn-detail">
                  <i class="fas fa-eye"></i> Detail
                </button>

                <button class="btn-action btn-success">
                  <i class="fas fa-receipt"></i> Bukti
                </button>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
</main>

<script>
  document.querySelectorAll('.view-control-btn').forEach(btn => {
    btn.addEventListener('click', function() {

      document.querySelectorAll('.view-control-btn')
        .forEach(b => b.classList.remove('active'));

      this.classList.add('active');

      const view = this.dataset.view;

      document.getElementById('tableView').style.display =
        view === 'table' ? 'block' : 'none';

      document.getElementById('timelineView').style.display =
        view === 'timeline' ? 'block' : 'none';
    });
  });
</script>


<?php $this->load->view('admin/layout/footer'); ?>
