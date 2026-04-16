 <?php $this->load->view('admin/layout/header'); ?>
 <?php $this->load->view('admin/layout/sidebar'); ?>
 <!-- Main Content -->
 <main class="main-content">
   <?php $this->load->view('admin/layout/topbar'); ?>

   <!-- Content Area (konten halaman pengaturan) -->
   <div class="content-area">
     <!-- Page Title -->
     <div class="page-header">
       <h1>Pengaturan Sistem</h1>
       <p>Kelola pengaturan aplikasi dan preferensi Anda di sini.</p>
     </div>

     <!-- Pengaturan Section -->
     <div class="settings-grid">
       <div class="card">
         <div class="card-header">
           <h3><i class="fas fa-user-cog"></i> Pengaturan Akun</h3>
         </div>
         <div class="card-body">
           <form class="settings-form">
             <div class="form-group">
               <label for="username">Username</label>
               <input type="text" id="username" value="admin_user" readonly>
             </div>
             <div class="form-group">
               <label for="email">Email</label>
               <input type="email" id="email" value="admin@example.com">
             </div>
             <div class="form-group">
               <label for="notifications">Notifikasi Email</label>
               <select id="notifications">
                 <option value="all">Semua Notifikasi</option>
                 <option value="important">Hanya Penting</option>
                 <option value="none">Tidak Ada</option>
               </select>
             </div>
             <button type="submit" class="btn-primary">Simpan Perubahan</button>
           </form>
         </div>
       </div>

       <div class="card">
         <div class="card-header">
           <h3><i class="fas fa-palette"></i> Tampilan</h3>
         </div>
         <div class="card-body">
           <div class="theme-options">
             <div class="theme-option" data-theme="light">
               <div class="theme-preview light-theme"></div>
               <p>Mode Terang</p>
             </div>
             <div class="theme-option" data-theme="dark">
               <div class="theme-preview dark-theme"></div>
               <p>Mode Gelap</p>
             </div>
             <div class="theme-option" data-theme="auto">
               <div class="theme-preview auto-theme"></div>
               <p>Sesuai Sistem</p>
             </div>
           </div>
         </div>
       </div>

     </div>
   </div>
 </main>
 <!-- script -->
 <script src="<?= base_url('assets/js/script.js') ?>"></script>
