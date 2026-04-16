<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>

<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- PANDUAN -->
  <div class="guide-container">

    <h2 class="guide-title">Panduan Penggunaan</h2>

    <div class="guide-grid">

      <div class="guide-card">
        <div class="step-number">1</div>
        <i class="fas fa-sign-in-alt guide-icon"></i>
        <h4>Login</h4>
        <p>Masukkan username dan password untuk masuk ke sistem.</p>
      </div>

      <div class="guide-card">
        <div class="step-number">2</div>
        <i class="fas fa-file-alt guide-icon"></i>
        <h4>Ajukan Peminjaman</h4>
        <p>Isi form peminjaman alat sesuai kebutuhan.</p>
      </div>

      <div class="guide-card">
        <div class="step-number">3</div>
        <i class="fas fa-clock guide-icon"></i>
        <h4>Menunggu Persetujuan</h4>
        <p>Admin akan memproses permintaan kamu.</p>
      </div>

      <div class="guide-card">
        <div class="step-number">4</div>
        <i class="fas fa-box guide-icon"></i>
        <h4>Ambil Alat</h4>
        <p>Datang ke petugas setelah disetujui.</p>
      </div>

      <div class="guide-card">
        <div class="step-number">5</div>
        <i class="fas fa-undo guide-icon"></i>
        <h4>Pengembalian</h4>
        <p>Kembalikan alat tepat waktu.</p>
      </div>

    </div>

  </div>

</main>

<!-- CSS -->
<style>
</style>

<!-- JS ANIMASI -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll('.guide-card');

    cards.forEach((card, index) => {
      setTimeout(() => {
        card.classList.add('show');
      }, index * 150);
    });
  });
</script>

<!-- Footer -->
<script src="<?= base_url('assets/js/script.js') ?>"></script>
