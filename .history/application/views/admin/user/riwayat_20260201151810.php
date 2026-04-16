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
        <div class=" table-responsive">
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
                        <span class="badge status-badge cancelled">Dikembalikan</span>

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
        <!-- Tampilan Timeline -->
        <div class="timeline-container">
          <?php if (!empty($timeline)): ?>
            <?php foreach ($timeline as $t): ?>
              <div class="timeline-item returned">
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                  <div class="timeline-header">
                    <strong><?= $t->kode_peminjaman ?></strong>
                    <span class="timeline-date">
                      <?= date('d M Y', strtotime($t->tanggal_kembali_real)) ?>
                    </span>
                  </div>

                  <div class="timeline-body">
                    <p><b>Peminjam:</b> <?= $t->nama_peminjam ?></p>
                    <p><b>Alat:</b> <?= $t->nama_alat ?> (<?= $t->jumlah ?>)</p>
                    <p><b>Kondisi:</b> <?= $t->kondisi_awal ?> → <?= $t->kondisi_akhir ?></p>
                    <p><b>Telat:</b> <?= $t->hari_telat ?> hari</p>
                    <p><b>Total Denda:</b>
                      <span class="denda">
                        Rp <?= number_format($t->total_denda, 0, ',', '.') ?>
                      </span>
                    </p>
                  </div>

                  <div class="timeline-status">
                    <span class="badge badge-success">Dikembalikan</span>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p style="text-align:center;color:#888;">Belum ada riwayat pengembalian</p>
          <?php endif; ?>
        </div>

      </div>
    </div>
</main>
<div class="timeline-container">
  <?php if (!empty($timeline)): ?>
    <?php foreach ($timeline as $t): ?>
      <div class="timeline-item returned">
        <div class="timeline-dot"></div>

        <div class="timeline-content">
          <div class="timeline-header">
            <strong><?= $t->kode_peminjaman ?></strong>
            <span class="timeline-date">
              <?= date('d M Y', strtotime($t->tanggal_kembali_real)) ?>
            </span>
          </div>

          <div class="timeline-body">
            <p><b>Peminjam:</b> <?= $t->nama_peminjam ?></p>
            <p><b>Alat:</b> <?= $t->nama_alat ?> (<?= $t->jumlah ?>)</p>
            <p><b>Kondisi:</b> <?= $t->kondisi_awal ?> → <?= $t->kondisi_akhir ?></p>
            <p><b>Telat:</b> <?= $t->hari_telat ?> hari</p>
            <p><b>Total Denda:</b>
              <span class="denda">
                Rp <?= number_format($t->total_denda, 0, ',', '.') ?>
              </span>
            </p>
          </div>

          <div class="timeline-status">
            <span class="badge badge-success">Dikembalikan</span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align:center;color:#888;">Belum ada riwayat pengembalian</p>
  <?php endif; ?>
</div>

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
