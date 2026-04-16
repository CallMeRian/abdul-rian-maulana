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
      <div class="  position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;">
        <?= $this->session->flashdata('danger') ?>
      </div>
    <?php endif; ?>

    <!-- Page Header dengan Tombol Aksi -->
    <div class="page-header with-actions">
      <div>
        <h1> Mengelola Data Alat</h1>
        <p>Kelola informasi alat, stok, kondisi, dan lokasi penyimpanan</p>
      </div>
      <div class="page-actions">
        <button class="btn-refresh" id="btnRefresh" onclick="location.reload()">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
        <a href="<?= base_url('alat/create') ?>" class="btn-primary" id="btnTambahAlat">
          <i class="fas fa-plus"></i> Tambah Alat Baru
        </a>
      </div>
    </div>

    <!-- Stats Cards untuk Ringkasan Alat -->
    <div class="stats-cards">
      <div class="card stat-card">
        <div class="card-icon primary">
          <i class="fas fa-tools"></i>
        </div>
        <div class="card-content">
          <h3 id="totalAlat"><?= $total_alat ?></h3>
          <p>Total Alat</p>
        </div>
      </div>

      <div class="card stat-card">
        <div class="card-icon success">
          <i class="fas fa-check-circle"></i>
        </div>
        <div class="card-content">
          <h3 id="alatBaik"><?= $alat_baik ?></h3>
          <p>Kondisi Baik</p>
        </div>
      </div>

      <div class="card stat-card">
        <div class="card-icon warning">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="card-content">
          <h3 id="alatRusak"><?= $alat_rusak ?></h3>
          <p>Kondisi Rusak</p>
        </div>
      </div>

      <div class="card stat-card">
        <div class="card-icon info">
          <i class="fas fa-times-circle"></i>
        </div>
        <div class="card-content">
          <h3 id="stokKritis"><?= $stok_kritis ?></h3>
          <p>Stok Kritis</p>
        </div>
      </div>
    </div>

    <!-- Filter dan Kontrol -->
    <div class="card filter-card">
      <div class="card-body">
        <div class="filter-controls">
          <div class="filter-group">
            <label for="filterKondisi"><i class="fas fa-filter"></i> Filter Kondisi</label>
            <select id="filterKondisi" class="select-filter">
              <option value="">Semua Kondisi</option>
              <option value="Baik">Baik</option>
              <option value="Rusak Ringan">Rusak Ringan</option>
              <option value="Rusak Berat">Rusak Berat</option>
              <option value="Dalam Perbaikan">Dalam Perbaikan</option>
            </select>
          </div>

          <div class="filter-group">
            <label for="filterLokasi"><i class="fas fa-map-marker-alt"></i> Filter Lokasi</label>
            <select id="filterLokasi" class="select-filter">
              <option value="">Semua Lokasi</option>
            </select>
          </div>

          <div class="filter-group">
            <label for="sortBy"><i class="fas fa-sort"></i> Urutkan</label>
            <select id="sortBy" class="select-filter">
              <option value="">-- Urutkan --</option>
              <option value="nama_asc">Nama A–Z</option>
              <option value="stok_asc">Stok Terendah</option>
              <option value="stok_desc">Stok Tertinggi</option>
            </select>
          </div>

          <button class="btn-secondary" id="btnResetFilter">
            <i class="fas fa-redo"></i> Reset Filter
          </button>
        </div>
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
        <div class="table-responsive">
          <table id="tableAlat">
            <thead>
              <tr>
                <th style="text-align:center">No</th>
                <th style="text-align:center">foto</th>
                <th style="text-align:center">Nama Alat</th>
                <th style="text-align:center">Stok</th>
                <th style="text-align:center">Kategori</th>
                <th style="text-align:center">Kode</th>
                <th style="text-align:center">Kondisi</th>
                <th style="text-align:center">Harga</th>
                <th style="text-align:center">Lokasi</th>
                <th style="text-align:center">Aksi</th>
              </tr>
            </thead>
            <tbody id="alatTable">
              <?php $no = 1;
              foreach ($alat as $a): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td>
                    <div class="alat-image">
                      <img src="<?= base_url('/assets/img/alat/' . $a->gambar) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">
                    </div>
                  </td>
                  <td class="nama-alat"><?= $a->nama_alat ?></td>
                  <td class="stok-alat">
                    <span class="stok-indicator <?= ($a->stok <= 5) ? 'stok-kritis' : 'stok-normal' ?>">
                      <?= $a->stok ?>
                      <?= ($a->stok <= 5) ? '(Kritis)' : '' ?>
                    </span>

                  </td>

                  <td><?= $a->nama_kategori ?></td>
                  <td><?= $a->kode_alat ?></td>
                  <td class="alat-status"><?= ucfirst($a->kondisi) ?></td>
                  <td class="harga"><?= $a->harga ?></td>
                  <td class="lokasi-alat"><?= $a->lokasi ?></td>
                  <td>
                    <div class="action-buttons">
                      <a href="<?= base_url('alat/edit/' . $a->id) ?>" class="btn-action btn-edit edit">
                        <i class="fas fa-edit"></i>
                      </a>

                      <a href="#"
                        class="btn-action btn-hapus hapus btn-confirm"
                        data-url="<?= base_url('alat/delete/' . $a->id) ?>"
                        data-title="Hapus Alat?"
                        data-text="Apakah kamu yakin ingin menghapus data ini?">
                        <i class="fas fa-trash"></i>
                      </a>

                      <button class="btn-action btn-detail btnDetail" data-id="<?= $a->id ?>">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                  </td>
        </div>
        </tr>
      <?php endforeach ?>
      </tbody>
      </table>
      </div>

      <div id="modalDetail">
        <div class="modal-box">

          <h3>Detail Alat</h3>
          <div class="img-alat">
            <img id="detailFoto" src="" alt="">
          </div>
          <div class="detail-alat">
            <p>Kode : <span id="detailKode"></span></p>
            <p>Nama Alat : <span id="detailNama"></span></p>
            <p>Stok : <span id="detailStok"></span></p>
            <p>Kategori : <span id="detailKategori"></span></p>
            <p>Harga : <span id="detailHarga"></span></p>
            <p>Lokasi : <span id="detailLokasi"></span></p>
          </div>

          <button id="closeModal">Tutup</button>

        </div>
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
<!-- footer -->

<script>
  const baseUrl = "<?= base_url() ?>";

  document.querySelectorAll(".btnDetail").forEach(function(btn) {
    btn.addEventListener("click", function() {
      let id = this.dataset.id;

      fetch("<?= base_url('alat/detail/') ?>" + id)
        .then((res) => res.json())
        .then((data) => {
          document.getElementById("modalDetail").style.display = "flex";

          document.getElementById("detailKode").innerText = data.kode;
          document.getElementById("detailNama").innerText = data.nama_alat;
          document.getElementById("detailStok").innerText = data.stok;
          document.getElementById("detailKategori").innerText = data.kategori;
          document.getElementById("detailHarga").innerText = data.harga;
          document.getElementById("detailLokasi").innerText = data.lokasi;
          document.getElementById("detailFoto").src =
            "<?= base_url('assets/img/alat/') ?>" + data.gambar;
        });
    });
  });
</script>
<script>
  const filterKondisi = document.getElementById('filterKondisi');
  const filterLokasi = document.getElementById('filterLokasi');
  const sortBy = document.getElementById('sortBy');
  const resetBtn = document.getElementById('btnResetFilter');

  const rows = document.querySelectorAll('#alatTable tr');

  function applyFilter() {
    rows.forEach(row => {
      const kondisi = row.querySelector('.alat-status').innerText.toLowerCase();
      const lokasi = row.querySelector('.lokasi-alat').innerText.toLowerCase();

      const kondisiFilter = filterKondisi.value.toLowerCase();
      const lokasiFilter = filterLokasi.value.toLowerCase();

      let show = true;

      if (kondisiFilter && kondisi !== kondisiFilter) show = false;
      if (lokasiFilter && lokasi !== lokasiFilter) show = false;

      row.style.display = show ? '' : 'none';
    });
  }

  function applySort() {
    const tbody = document.getElementById('alatTable');
    const sortedRows = Array.from(rows);

    if (sortBy.value === 'nama_asc') {
      sortedRows.sort((a, b) =>
        a.querySelector('.nama-alat').innerText.localeCompare(
          b.querySelector('.nama-alat').innerText
        )
      );
    }

    if (sortBy.value === 'stok_asc') {
      sortedRows.sort((a, b) =>
        parseInt(a.querySelector('.stok-alat').innerText) -
        parseInt(b.querySelector('.stok-alat').innerText)
      );
    }

    if (sortBy.value === 'stok_desc') {
      sortedRows.sort((a, b) =>
        parseInt(b.querySelector('.stok-alat').innerText) -
        parseInt(a.querySelector('.stok-alat').innerText)
      );
    }

    tbody.innerHTML = '';
    sortedRows.forEach(row => tbody.appendChild(row));
  }

  filterKondisi.addEventListener('change', applyFilter);
  filterLokasi.addEventListener('change', applyFilter);
  sortBy.addEventListener('change', applySort);

  resetBtn.addEventListener('click', () => {
    filterKondisi.value = '';
    filterLokasi.value = '';
    sortBy.value = '';
    rows.forEach(row => row.style.display = '');
  });
</script>
<?php $this->load->view('admin/layout/footer'); ?>
