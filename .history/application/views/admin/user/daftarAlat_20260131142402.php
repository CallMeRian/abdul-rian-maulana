 <?php $this->load->view('admin/layout/header'); ?>
 <?php $this->load->view('admin/layout/sidebar'); ?>
 <!-- Main Content -->
 <main class="main-content">
   <?php $this->load->view('admin/layout/topbar'); ?>

   <!-- Content Area -->
   <div class="content-area">
     <?php if ($this->session->flashdata('dangerFull')): ?>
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
         <?= $this->session->flashdata('dangerFull') ?>
       </div>
     <?php endif; ?>

     <?php if ($this->session->flashdata('approve')): ?>
       <div
         id="notif-success"
         style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
         <i class="fas fa-circle-check" style="color:#12b76a;font-size:18px;"></i>
         <?= $this->session->flashdata('approve') ?>
       </div>
     <?php endif; ?>

     <?php if ($this->session->flashdata('reject')): ?>
       <div
         id="notif-success"
         style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
         <i class="fas fa-circle-check" style="color: #12b76a;font-size:18px;"></i>
         <?= $this->session->flashdata('reject') ?>
       </div>
     <?php endif; ?>

     <?php if ($this->session->flashdata('requestCreatePeminjaman')): ?>
       <div
         id="notif-success"
         style="
                position: fixed;
                top: 110px;
                right: 20px;

                background: #ecfdf3;
                color: #262424;

                padding: 16px 26px;
                font-size: 13px;
                font-weight: bold;


                border-radius: 17px;
                border: 2px solid #12b76a ;

                z-index: 9999;
                ">
         <i class="fas fa-circle-check" style="color: #12b76a;font-size:18px;"></i>
         <?= $this->session->flashdata('requestCreatePeminjaman') ?>
       </div>
     <?php endif; ?>



     <!-- Page Header dengan Tombol Aksi -->
     <div class="page-header with-actions">
       <div>
         <h1><i class="fas fa-clipboard-list"></i> Data Peminjaman Alat</h1>
         <p>Kelola peminjaman, pengembalian, dan status alat yang dipinjam</p>
       </div>
       <div class="page-actions">
         <button class="btn-refresh" id="btnRefresh">
           <i class="fas fa-sync-alt"></i> Refresh
         </button>
         <a href="<?= base_url('peminjaman/create') ?>" class="btn-primary">
           + Tambah peminjaman
         </a>
       </div>
     </div>

     <!-- Stats Cards untuk Ringkasan Peminjaman -->
     <div class="stats-cards">
       <div class="card stat-card">
         <div class="card-icon primary">
           <i class="fas fa-clock"></i>
         </div>
         <div class="card-content">
           <h3 id="totalPending">3</h3>
           <p>Menunggu</p>
         </div>
       </div>

       <div class="card stat-card">
         <div class="card-icon success">
           <i class="fas fa-check-circle"></i>
         </div>
         <div class="card-content">
           <h3 id="totalAktif">8</h3>
           <p>Sedang Dipinjam</p>
         </div>
       </div>

       <div class="card stat-card">
         <div class="card-icon warning">
           <i class="fas fa-exclamation-triangle"></i>
         </div>
         <div class="card-content">
           <h3 id="totalTerlambat">2</h3>
           <p>Terlambat</p>
         </div>
       </div>

       <div class="card stat-card">
         <div class="card-icon info">
           <i class="fas fa-history"></i>
         </div>
         <div class="card-content">
           <h3 id="totalSelesai">24</h3>
           <p>Selesai</p>
         </div>
       </div>
     </div>

     <!-- Filter dan Kontrol -->
     <div class="card filter-card">
       <div class="card-body">
         <div class="filter-controls">
           <div class="filter-group">
             <label for="filterStatus"><i class="fas fa-filter"></i> Filter Status</label>
             <select id="filterStatus" class="select-filter">
               <option value="">Semua Status</option>
               <option value="pending">Menunggu Konfirmasi</option>
               <option value="disetujui">Disetujui</option>
               <option value="ditolak">Ditolak</option>
               <option value="aktif">Sedang Dipinjam</option>
               <option value="terlambat">Terlambat</option>
               <option value="selesai">Selesai</option>
             </select>
           </div>

           <div class="filter-group">
             <label for="filterTanggal"><i class="fas fa-calendar"></i> Filter Tanggal</label>
             <select id="filterTanggal" class="select-filter">
               <option value="">Semua Tanggal</option>
               <option value="hari-ini">Hari Ini</option>
               <option value="minggu-ini">Minggu Ini</option>
               <option value="bulan-ini">Bulan Ini</option>
               <option value="custom">Tanggal Custom</option>
             </select>
           </div>

           <div class="filter-group date-range-group" id="dateRangeGroup" style="display: none;">
             <label for="dateRange"><i class="fas fa-calendar-alt"></i> Rentang Tanggal</label>
             <input type="text" id="dateRange" class="date-range-input" placeholder="Pilih rentang tanggal">
           </div>

           <div class="filter-group">
             <label for="filterPeminjam"><i class="fas fa-user"></i> Peminjam</label>
             <select id="filterPeminjam" class="select-filter">
               <option value="">Semua Peminjam</option>
               <option value="1">Budi Santoso</option>
               <option value="2">Siti Aminah</option>
               <option value="3">Agus Wijaya</option>
               <option value="4">Dewi Lestari</option>
             </select>
           </div>

           <button class="btn-secondary" id="btnResetFilter">
             <i class="fas fa-redo"></i> Reset Filter
           </button>
         </div>
       </div>
     </div>

     <!-- Quick Actions -->
     <div class="quick-actions">
       <button class="quick-action-btn" id="btnSetujuiSemua">
         <i class="fas fa-check-double"></i> Setujui Semua Pending
       </button>
       <button class="quick-action-btn" id="btnReminder">
         <i class="fas fa-bell"></i> Kirim Reminder
       </button>
       <button class="quick-action-btn" id="btnLaporanHarian">
         <i class="fas fa-file-alt"></i> Laporan Harian
       </button>
     </div>

     <!-- Tabel Data Peminjaman -->
     <div class="card table-card">
       <div class="card-header">
         <h3>Daftar Peminjaman</h3>
         <div class="table-info">
           <span id="tableInfo">Menampilkan 0 dari 0 peminjaman</span>
           <button class="btn-view-mode" id="btnToggleView">
             <i class="fas fa-th-large"></i> Tampilan Kartu
           </button>
         </div>
       </div>

       <!-- Tampilan Tabel -->
       <div class="card-body table-view" id="tableView">
         <div class="table-responsive">
           <table id="tablePeminjaman">
             <thead>
               <tr>
                 <th>No</th>
                 <th>Peminjam</th>
                 <th>Alat</th>
                 <th>Kondisi</th>
                 <th>Jumlah</th>
                 <th>Tanggal</th>
                 <th>Denda</th>
                 <th>Status</th>
                 <th>Aksi</th>
               </tr>
             </thead>
             <tbody id="tbodyPeminjaman">
               <?php $no = 1;
                foreach ($peminjaman as $p): ?>
                 <tr>
                   <td><?= $no++ ?></td>
                   <td><?= $p->nama_peminjam ?></td>
                   <td><?= $p->nama_alat ?></td>
                   <td><?= $this->config->item('kondisi_label')[$p->kondisi_awal] ?> →
                     <?= $p->kondisi_akhir
                        ? $this->config->item('kondisi_label')[$p->kondisi_akhir]
                        : '-' ?></td>
                   <td><?= $p->jumlah ?></td>
                   <td>
                     <div style="font-size: 12px;">
                       <div>pinjam: <?= $p->tanggal_pinjam ?></div>
                       <div> kembali: <?= $p->tanggal_kembali_real ?? '-' ?>
                       </div>
                     </div>
                   </td>
                   <td>
                     <?php $total_denda = (int) ($p->total_denda ?? 0); ?>

                     <?php if ($total_denda > 0): ?>
                       <span class="denda-amount denda-medium">
                         Rp <?= number_format($total_denda, 0, ',', '.') ?>
                       </span>
                     <?php else: ?>
                       <span class="denda-amount denda-null">
                         Tidak ada
                       </span>
                     <?php endif; ?>
                   </td>


                   <td>
                     <?php if ($p->status == 'pending'): ?>
                       <span class="badge status-badge pending">Pending</span>
                     <?php elseif ($p->status == 'disetujui'): ?>
                       <span class="badge status-badge completed">Disetujui</span>
                     <?php else: ?>

                       <span class="status-badge completed "><?= ucfirst($p->status) ?></span>
                     <?php endif; ?>
                   </td>
                   <td>

                     <div class="action-buttons">
                       <?php if ($p->status == 'pending'): ?>
                         <a href="<?= base_url('peminjaman/approve/' . $p->id) ?>"
                           class="status-badge processing approve">Approve</a>

                         <a href="<?= base_url('peminjaman/reject/' . $p->id) ?>"
                           class="status-badge processing"
                           data-url="<?= base_url('peminjaman/reject/' . $p->id) ?>">
                           Reject
                         </a>
                       <?php endif ?>


                       <?php if (in_array($p->status, ['pending', 'ditolak', 'dikembalikan'])): ?>
                         <a href="<?= base_url('peminjaman/delete/' . $p->id) ?>"
                           class="status-badge hapus btn-delete"
                           data-title="Hapus Alat?"
                           data-text="Data yang dihapus tidak bisa dikembalikan."

                           data-url="<?= base_url('peminjaman/delete/' . $p->id) ?>">
                           Hapus
                         </a>
                       <?php endif ?>
                     </div>

                   </td>
                 </tr>
               <?php endforeach ?>
             </tbody>
           </table>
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


       <div class="card-body card-view" id="cardView">
         <div class="cards-container" id="cardsContainer">

           <?php foreach ($peminjaman as $p): ?>
             <div class="peminjaman-card status-badge processing<?= $p->status ?>">
               <div class="card-header-row">
                 <div class="card-kode"><?= $p->nama_alat ?></div>
                 <span class="card-status status-<?= $p->status ?>">
                   <?= ucfirst($p->status) ?>
                 </span>
               </div>

               <div class="card-body-content">
                 <div class="card-info-row">
                   <span class="card-info-label">Peminjam</span>
                   <span class="card-info-value"><?= $p->nama_peminjam ?></span>
                 </div>

                 <div class="card-info-row">
                   <span class="card-info-label">Tanggal</span>
                   <span class="card-info-value">
                     <?= $p->tanggal_pinjam ?> - <?= $p->tanggal_kembali ?>
                   </span>
                 </div>

                 <div class="card-info-row">
                   <span class="card-info-label">Denda</span>
                   <span class="card-info-value denda-amount denda-medium">
                     <?= $p->total_denda > 0 ? rupiah($p->total_denda) : 'Tidak ada' ?>
                   </span>
                 </div>

                 <div class="card-info-row">
                   <span class="card-info-label">Total Alat</span>
                   <span class="card-info-value"><?= $p->jumlah ?></span>
                 </div>
               </div>

               <div class="card-alat-list">
                 <div class="card-alat-item">
                   <span><?= $p->nama_alat ?></span>
                   <span><?= $p->jumlah ?></span>
                 </div>
               </div>

               <div class="card-actions">
                 <a href="<?= base_url('peminjaman/detail/' . $p->id) ?>" class="btn-action btn-detail">
                   <i class="fas fa-eye"></i>
                 </a>

                 <?php if ($p->status === 'aktif'): ?>
                   <a href="<?= base_url('peminjaman/kembalikan/' . $p->id) ?>" class="btn-action btn-success">
                     <i class="fas fa-undo"></i>
                   </a>
                 <?php endif; ?>

                 <a href="<?= base_url('peminjaman/delete/' . $p->id) ?>" class="btn-action btn-hapus">
                   <i class="fas fa-trash"></i>
                 </a>
               </div>
             </div>
           <?php endforeach; ?>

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
     </div>
   </div>
 </div>
 <!-- Footer -->
 <?php $this->load->view('admin/layout/footer'); ?>
