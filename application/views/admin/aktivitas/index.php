 <?php $this->load->view('admin/layout/header'); ?>
 <?php $this->load->view('admin/layout/sidebar'); ?>
 <!-- Main Content -->
 <main class="main-content">
   <?php $this->load->view('admin/layout/topbar'); ?>


   <!-- Content Area -->
   <div class="content-area">
     <!-- Page Header dengan Tombol Aksi -->
     <div class="page-header with-actions">
       <div>
         <h1><i class="fas fa-history"></i> Log Aktivitas Sistem</h1>
         <p>Pantau semua aktivitas sistem, login, perubahan data, dan event penting</p>
       </div>
     </div>


     <!-- Tabel Log -->
     <div class="card log-card">
       <div class="card-header">
         <h3>Aktivitas Sistem</h3>
         <div class="log-info">
           <span id="unreadCount">Memuat...</span>
           <div class="log-update">
             <i class="fas fa-clock"></i>
             <span id="lastUpdate">-</span>
           </div>
         </div>


         <div class="header-right">
           <div class="log-indicator" id="logIndicator">
             <div class="indicator-dot"></div>
             <span>Log Aktif</span>
           </div>
           <div class="header-actions">
             <button class="btn-export" id="btnExport">
               <i class="fas fa-file-export"></i> Export
             </button>
             <button class="btn-print" id="btnPrint">
               <i class="fas fa-print"></i> Print
             </button>
             <button class="btn-clear" id="btnClearLogs">
               <i class="fas fa-trash-alt"></i> Hapus Log
             </button>
           </div>
         </div>

       </div>

       <!-- Tampilan Tabel -->
       <div class="card-body table-view active" id="tableView">
         <div class="table-responsive">
           <table id="logTable">
             <thead>
               <tr class="aktivitasTr">
                 <th width="50">
                   <input type="checkbox" id="selectAll">
                 </th>
                 <th>Waktu</th>
                 <th>Level</th>
                 <th>Action</th>
                 <th>Message</th>
                 <th>pengguna</th>
                 <th>IP</th>
                 <th>Aksi</th>
               </tr>
             </thead>
             <tbody id="log-body">

             </tbody>
           </table>
         </div>

         <!-- Pagination -->
         <div class="pagination">
           <div class="pagination-left">
             <span class="page-info">Menampilkan <span id="pageStart">0</span>-<span id="pageEnd">0</span> dari <span id="totalLogs">0</span></span>
           </div>
           <div class="pagination-right">
             <button class="pagination-btn" id="btnFirst" disabled>
               <i class="fas fa-angle-double-left"></i>
             </button>
             <button class="pagination-btn" id="btnPrev" disabled>
               <i class="fas fa-chevron-left"></i>
             </button>
             <div class="page-numbers" id="pageNumbers">
               <!-- Page numbers akan di-generate -->
             </div>
             <button class="pagination-btn" id="btnNext">
               <i class="fas fa-chevron-right"></i>
             </button>
             <button class="pagination-btn" id="btnLast">
               <i class="fas fa-angle-double-right"></i>
             </button>
           </div>
         </div>
       </div>

       <!-- Tampilan Timeline -->
       <div class="card-body timeline-view" id="timelineView">
         <div class="log-timeline" id="logTimeline">
           <!-- Timeline akan dimuat via JavaScript -->
         </div>
       </div>

       <!-- Tampilan Compact -->
       <div class="card-body compact-view" id="compactView">
         <div class="log-stream" id="logStream">
           <!-- Log stream akan dimuat via JavaScript -->
         </div>
       </div>
     </div>

     <!-- Log Statistics -->
     <div class="log-statistics">
       <div class="stat-card">
         <div class="card-header">
           <h4><i class="fas fa-chart-bar"></i> Distribusi Level Log</h4>
         </div>
         <div class="card-body">
           <div class="level-chart" id="levelChart">
             <!-- Chart akan dimuat via JavaScript -->
           </div>
         </div>
       </div>

       <div class="stat-card">
         <div class="card-header">
           <h4><i class="fas fa-chart-pie"></i> Aktivitas per Modul</h4>
         </div>
         <div class="card-body">
           <div class="module-chart" id="moduleChart">
             <!-- Chart akan dimuat via JavaScript -->
           </div>
         </div>
       </div>

       <div class="stat-card">
         <div class="card-header">
           <h4><i class="fas fa-user-clock"></i> Aktivitas Pengguna</h4>
         </div>
         <div class="card-body">
           <div class="user-activity" id="userActivity">
             <!-- User activity akan dimuat via JavaScript -->
           </div>
         </div>
       </div>
     </div>

     <!-- Recent Critical Events -->
     <div class="card critical-events">
       <div class="card-header">
         <h3><i class="fas fa-exclamation-circle"></i> Event Kritis Terbaru</h3>
         <button class="btn-link" id="btnViewAllCritical">
           Lihat Semua
         </button>
       </div>
       <div class="card-body">
         <div class="events-list" id="criticalEventsList">
           <!-- Critical events akan dimuat via JavaScript -->
         </div>
       </div>
     </div>
   </div>

 </main>
 <script>
   fetch("<?= base_url('Aktivitas/get_logs') ?>")
     .then(res => res.json())
     .then(data => {
       let html = '';
       data.forEach(log => {
         html += `
        <tr>
       <td>
  <input
    type="checkbox"
    class="log-select"
    name="selected_logs[]"
    value="${log.id}"
  >
</td>
          <td>${log.created_at}</td>
          <td>
          <span class="level-badge level-${log.level}">
          ${log.level.toUpperCase()}
          </span>
          </td>
          <td>${log.action}</td>
          <td>${log.message}</td>
             <td>
            ${log.nama_user ?? 'System'}
            <br>
          </td>
          <td>${log.ip_address}</td>
          <td>
                  <div class="action-buttons" data-id="${log.id}">
                    <button class="btn-action btn-detail" onclick="viewLogDetail(12)" title="Detail">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-action btn-copy" onclick="copyLogDetails(12)" title="Copy">
                        <i class="fas fa-copy"></i>
                    </button>
                    ${log.is_read == 0 ? `
                    <button class="btn-action btn-mark"
                      onclick="markLogAsRead(${log.id})"
                      title="Tandai Sudah Dibaca">
                      <i class="fas fa-check"></i>
                    </button>
                  ` : `
                  `}

                </div>
            </td>
        </tr>
      `;
       });
       document.getElementById('log-body').innerHTML = html;
     });
 </script>
 <script>
   document.getElementById('selectAll').addEventListener('change', function() {
     document.querySelectorAll('.log-select').forEach(cb => {
       cb.checked = this.checked;
     });
   });
 </script>

 <script>
   function markLogAsRead(id) {
     fetch(`<?= base_url('aktivitas/mark_read/') ?>${id}`, {
         method: 'POST'
       })
       .then(res => res.json())
       .then(res => {
         if (res.status === 'ok') {

           // update badge di tabel
           const container = document.querySelector(
             `.action-buttons[data-id="${id}"]`
           );

           if (!container) return;

           const btn = container.querySelector('.btn-mark');
           if (btn) btn.remove();

           container.insertAdjacentHTML(
             'beforeend',
             ``
           );

           // 🔥 UPDATE JUMLAH UNREAD
           loadUnreadCount();
         }
       });


   }
 </script>

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


 <script>
   function loadUnreadCount() {
     fetch("<?= base_url('aktivitas/count_unread') ?>")
       .then(res => res.json())
       .then(res => {
         const el = document.getElementById('unreadCount');

         if (res.total > 0) {
           el.innerHTML = `<strong>${res.total}</strong> log belum dibaca`;
         } else {
           el.innerHTML = `Tidak ada log belum dibaca`;
         }
       });
   }

   loadUnreadCount();
 </script>


 <script>
   function deleteLogs(ids) {
     fetch("<?= base_url('aktivitas/delete_logs') ?>", {
         method: 'POST',
         headers: {
           'Content-Type': 'application/json'
         },
         body: JSON.stringify({
           ids
         })
       })
       .then(res => res.json())
       .then(res => {
         if (res.status === 'ok') {

           Swal.fire({
             icon: 'success',
             title: 'Berhasil',
             text: 'Log berhasil dihapus',
             timer: 1500,
             showConfirmButton: false
           });

           ids.forEach(id => {
             const checkbox = document.querySelector(`.log-select[value="${id}"]`);
             if (checkbox) checkbox.closest('tr').remove();
           });

         } else {
           Swal.fire('Gagal', 'Log gagal dihapus', 'error');
         }
       });
   }
 </script>
 <script>
   document.getElementById('btnClearLogs').addEventListener('click', function() {
     const checked = document.querySelectorAll('.log-select:checked');

     if (checked.length === 0) {
       Swal.fire('Oops', 'Pilih log terlebih dahulu', 'warning');
       return;
     }

     const ids = Array.from(checked).map(cb => cb.value);

     Swal.fire({
       title: 'Yakin hapus?',
       text: 'Data tidak bisa dikembalikan!',
       icon: 'warning',
       showCancelButton: true,
       confirmButtonText: 'Ya, hapus',
       cancelButtonText: 'Batal',
       confirmButtonColor: '#d33',
       width: window.innerWidth < 600 ? '90%' : '400px'
     }).then(result => {
       if (result.isConfirmed) {
         deleteLogs(ids);
       }
     });
   });
 </script>






 <!-- Footer -->
 <script src="<?= base_url('assets/js/script.js') ?>"></script>
