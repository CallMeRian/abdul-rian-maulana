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
     <?php if ($this->session->flashdata('approveAdmin')): ?>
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
         <?= $this->session->flashdata('approveAdmin') ?>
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
         <?php if ($this->session->userdata('role') === 'user'): ?>
           <a href="<?= base_url('peminjaman/create') ?>" class="btn-primary">
             + Tambah peminjaman
           </a>
         <?php endif; ?>




       </div>
     </div>

     <!-- Stats Cards untuk Ringkasan Peminjaman -->
     <?php if ($this->session->userdata('role') == 'admin'): ?>
       <div class="stats-cards">
         <div class="card stat-card">
           <div class="card-icon primary">
             <i class="fas fa-clock"></i>
           </div>
           <div class="card-content">
             <h3 id="totalPending"><?= $total_pending ?></h3>
             <p>Menunggu</p>
           </div>
         </div>

         <div class="card stat-card">
           <div class="card-icon success">
             <i class="fas fa-check-circle"></i>
           </div>
           <div class="card-content">
             <h3 id="totalAktif"><?= $total_aktif ?></h3>
             <p>Sedang Dipinjam</p>
           </div>
         </div>

         <div class="card stat-card">
           <div class="card-icon warning">
             <i class="fas fa-exclamation-triangle"></i>
           </div>
           <div class="card-content">
             <h3 id="totalTerlambat"><?= $total_terlambat ?></h3>
             <p>Terlambat</p>
           </div>
         </div>

         <div class="card stat-card">
           <div class="card-icon info">
             <i class="fas fa-history"></i>
           </div>
           <div class="card-content">
             <h3 id="totalSelesai"><?= $total_selesai ?></h3>
             <p>Selesai</p>
           </div>
         </div>
       </div>
     <?php endif; ?>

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
           <table id="tabelPeminjaman">
             <thead>
               <tr>
                 <th>No</th>
                 <th>Gambar</th>
                 <th>Peminjam</th>
                 <th>Alat</th>
                 <th>Kondisi</th>
                 <th>Jumlah</th>
                 <th>Tanggal</th>
                 <th>Denda</th>
                 <th>Status</th>
                 <?php if (in_array($this->session->userdata('role'), ['petugas', 'admin'])): ?>
                   <th>Aksi</th>
                 <?php endif; ?>


               </tr>
             </thead>
             <tbody id="tbodyPeminjaman">
               <?php $no = 1;
                foreach ($peminjaman as $p): ?>
                 <tr class="row-item">
                   <td><?= $no++ ?></td>
                   <td>
                     <div class="alat-image">
                       <img src="<?= base_url('assets/img/alat/') . $p->gambar ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;alt=">
                     </div>
                   </td>
                   <td><?= $p->nama_peminjam ?></td>
                   <td><?= $p->nama_alat ?> <b>code :<?= $p->kode_peminjaman ?></b></td>
                   <td><?= $this->config->item('kondisi_label')[$p->kondisi_awal] ?> →
                     <?= $p->kondisi_akhir
                        ? $this->config->item('kondisi_label')[$p->kondisi_akhir]
                        : '-' ?></td>
                   <td><?= $p->jumlah ?></td>
                   <td>
                     <div style=" font-size: 12px;">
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
                     <?php if ($p->status === 'pending'): ?>
                       <span class="badge status-badge pending">Pending</span>

                     <?php elseif ($p->status === 'approved'): ?>
                       <span class="badge status-badge completed">Disetujui</span>

                     <?php elseif ($p->status === 'on_loan'): ?>
                       <span class="badge status-badge processing">Dipinjam</span>

                     <?php elseif ($p->status === 'returned'): ?>
                       <span class="badge status-badge completed">Selesai</span>

                     <?php endif; ?>
                   </td>

                   <td>
                     <?php if ($this->session->userdata('role') === 'admin'): ?>
                       <div class="action-buttons">

                         <!-- PENDING -->
                         <button class="btn-action btn-detail" onclick="lihatDetail(1)" title="Detail">
                           <i class="fas fa-eye"></i>
                         </button>
                         <?php if ($p->status === 'pending'): ?>

                           <!-- APPROVE -->
                           <a href="<?= base_url('peminjaman/approve_admin/' . $p->id) ?>"
                             class="btn-action btn-edit  approveAdmin"
                             data-title="Approve Alat"
                             data-text="test"
                             data-url="<?= base_url('peminjaman/approve_admin/' . $p->id) ?>">
                             <i class="fas fa-check"></i>
                           </a>


                           <!-- TOLAK (DELETE) -->
                           <a href="<?= base_url('peminjaman/delete/' . $p->id) ?>"
                             class="btn-action btn-hapus hapus btn-delete"
                             data-title="Tolak Peminjaman?"
                             data-text="Peminjaman akan dibatalkan dan dihapus."
                             data-url="<?= base_url('peminjaman/delete/' . $p->id) ?>">
                             <i class="fas fa-times"></i>
                           </a>

                           <!-- RETURNED -->
                         <?php elseif ($p->status === 'returned'): ?>

                           <!-- HAPUS DATA -->
                           <a href="<?= base_url('peminjaman/delete/' . $p->id) ?>"
                             class="btn-action btn-hapus hapus btn-delete"
                             data-title="Hapus Data?"
                             data-text="Data yang dihapus tidak bisa dikembalikan."
                             data-url="<?= base_url('peminjaman/delete/' . $p->id) ?>">
                             <i class="fas fa-trash"></i>
                           </a>

                         <?php endif; ?>

                       </div>
                     <?php endif; ?>
                   </td>

                 </tr>
               <?php endforeach ?>
             </tbody>
           </table>
         </div>

         <!-- Pagination -->
         <div class="pagination" data-table="tabelPeminjaman">
           <button class="btnPrev pagination-btn " disabled>
             <i class="fas fa-chevron-left"></i> Sebelumnya
           </button>
           <div class="pagination-info">
             Halaman <span id="currentPage">1</span> dari <span id="totalPages">1</span>
           </div>
           <button class="btnNext pagination-btn">
             Selanjutnya <i class="fas fa-chevron-right"></i>
           </button>
         </div>
       </div>


       <div class="card-body card-view" id="cardView">
         <div class="cards-container" id="cardsContainer">

           <?php foreach ($peminjaman as $p): ?>
             <div class="peminjaman-card">
               <div class="card-header-row">
                 <div class="card-kode"><?= $p->nama_alat ?></div>
                 <span>
                   <?php if ($p->status === 'pending'): ?>
                     <span class="badge status-badge pending">Pending</span>

                   <?php elseif ($p->status === 'approved'): ?>
                     <span class="badge status-badge completed">Disetujui</span>

                   <?php elseif ($p->status === 'on_loan'): ?>
                     <span class="badge status-badge processing">Dipinjam</span>

                   <?php elseif ($p->status === 'returned'): ?>
                     <span class="badge status-badge completed">Selesai</span>

                   <?php endif; ?> </span>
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
                     <?= ($p->denda ?? 0) > 0 ? rupiah($p->denda) : 'Tidak ada' ?>
                   </span>
                 </div>

                 <div class="card-info-row">
                   <span class="card-info-label">Total Alat</span>
                   <span class="card-info-value"><?= $p->jumlah ?></span>
                 </div>
               </div>

               <div class="card-alat-list">
                 <div class="card-alat-item">
                   <span>code :</span>
                   <span><?= $p->kode_peminjaman ?></span>
                   <img src="<?= base_url('assets/barcode/' . $p->barcode) ?>" alt="" width="200">
                 </div>
               </div>

               <div class="card-actions">
                 <a href="<?= base_url('peminjaman/detail/' . $p->id) ?>" class="btn-action btn-detail">
                   <i class="fas fa-eye"></i>
                 </a>

                 <?php if ($p->status === 'on_loan'): ?>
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

       <div class="modal modal-lg" id="modalDetailPeminjaman">
         <div class="modal-content">
           <div class="modal-header">
             <h3 id="detailTitle">Detail Peminjaman: PJN-202310-003</h3>
             <button class="modal-close" id="modalDetailClose">×</button>
           </div>
           <div class="modal-body">
             <div class="detail-container" id="detailContainer">
               <div class="detail-section">
                 <h4><i class="fas fa-info-circle"></i> Informasi Umum</h4>
                 <div class="detail-info-grid">
                   <div class="detail-info-item">
                     <span class="detail-label">Kode Peminjaman</span>
                     <span class="detail-value">PJN-202310-003</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Status</span>
                     <span class="detail-value">Selesai</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Tanggal Dibuat</span>
                     <span class="detail-value">9/10/2023, 09.15.00</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Disetujui Oleh</span>
                     <span class="detail-value">Admin</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Tanggal Disetujui</span>
                     <span class="detail-value">9/10/2023, 10.00.00</span>
                   </div>
                 </div>
               </div>

               <div class="detail-section">
                 <h4><i class="fas fa-user"></i> Informasi Peminjam</h4>
                 <div class="detail-info-grid">
                   <div class="detail-info-item">
                     <span class="detail-label">Nama Peminjam</span>
                     <span class="detail-value">Agus Wijaya</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">ID/NIM</span>
                     <span class="detail-value">2023003</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Kontak</span>
                     <span class="detail-value">082112345678</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Penanggung Jawab</span>
                     <span class="detail-value">Prof. Sri</span>
                   </div>
                 </div>
               </div>

               <div class="detail-section">
                 <h4><i class="fas fa-calendar-alt"></i> Waktu Peminjaman</h4>
                 <div class="detail-info-grid">
                   <div class="detail-info-item">
                     <span class="detail-label">Tanggal Pinjam</span>
                     <span class="detail-value">10 Okt 2023</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Tanggal Kembali</span>
                     <span class="detail-value">12 Okt 2023</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Tanggal Dikembalikan</span>
                     <span class="detail-value">13 Okt 2023</span>
                   </div>
                   <div class="detail-info-item">
                     <span class="detail-label">Keperluan</span>
                     <span class="detail-value">Penelitian</span>
                   </div>
                 </div>
               </div>

               <div class="detail-section">
                 <h4><i class="fas fa-tools"></i> Alat yang Dipinjam</h4>
                 <table class="detail-alat-table">
                   <thead>
                     <tr>
                       <th>Nama Alat</th>
                       <th>Kode</th>
                       <th>Jumlah</th>
                       <th>Stok Tersedia</th>
                     </tr>
                   </thead>
                   <tbody>

                     <tr>
                       <td>Oscilloscope</td>
                       <td>ALAT-004</td>
                       <td>1</td>
                       <td>3</td>
                     </tr>

                   </tbody>
                 </table>
               </div>


               <div class="detail-section">
                 <h4><i class="fas fa-sticky-note"></i> Catatan</h4>
                 <div style="background-color: #f8f9fc; padding: 15px; border-radius: 6px; border: 1px solid #e3e6f0;">
                   Terlambat mengembalikan 1 hari
                 </div>
               </div>


               <div class="detail-actions">


                 <button class="btn-secondary" onclick="closeDetailModal()">
                   Tutup
                 </button>
               </div>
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

 <script>
   const baseUrl = "<?= base_url() ?>";
 </script>
 <script>
   function lihatDetail(id) {
     document
       .getElementById("modalDetailPeminjaman")
       .classList.add("active");
   }

   function closeDetailModal() {
     document
       .getElementById("modalDetailPeminjaman")
       .classList.remove("active");
   }


   // tombol X (pojok kanan)
   document.getElementById("modalDetailClose").addEventListener("click", function() {
     closeDetailModal();
   });
 </script>

 <?php if (!empty($detail_id)) : ?>
   <script>
     document.addEventListener("DOMContentLoaded", function() {
       openDetailModal(<?= $detail_id ?>);
     });
   </script>
 <?php endif; ?>

 <?php $this->load->view('admin/layout/footer'); ?>
