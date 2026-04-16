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
  .guide-container {
    padding: 20px 30px;
  }

  .guide-title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
  }

  /* GRID */
  .guide-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
  }

  /* CARD */
  .guide-card {
    position: relative;
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateY(20px);
  }

  /* ANIMASI MASUK */
  .guide-card.show {
    opacity: 1;
    transform: translateY(0);
  }

  /* HOVER */
  .guide-card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
  }

  /* ICON */
  .guide-icon {
    font-size: 28px;
    color: #4f46e5;
    margin-bottom: 10px;
  }

  /* STEP */
  .step-number {
    position: absolute;
    top: -10px;
    left: -10px;
    background: #4f46e5;
    color: #fff;
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 50px;
    font-weight: bold;
  }

  .guide-card h4 {
    margin: 10px 0 5px;
  }

  .guide-card p {
    font-size: 13px;
    color: #555;
  }

  /* =========================
   DARK MODE
========================= */

  body.dark-mode {
    background: #0f172a;
    color: #e5e7eb;
  }

  /* CONTAINER */
  body.dark-mode .guide-container {
    background: transparent;
  }

  /* TITLE */
  body.dark-mode .guide-title {
    color: #f1f5f9;
  }

  /* CARD */
  body.dark-mode .guide-card {
    background: #1e293b;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);
  }

  /* HOVER */
  body.dark-mode .guide-card:hover {
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.8);
  }

  /* ICON */
  body.dark-mode .guide-icon {
    color: #818cf8;
    /* lebih soft ungu */
  }

  /* TEXT */
  body.dark-mode .guide-card h4 {
    color: #f1f5f9;
  }

  body.dark-mode .guide-card p {
    color: #cbd5f5;
  }

  /* STEP NUMBER */
  body.dark-mode .step-number {
    background: #6366f1;
    color: #fff;
  }

  /* ANIMASI tetap smooth */
  body.dark-mode .guide-card {
    transition: all 0.3s ease;
  }

  /* =========================
   RESPONSIVE MOBILE
========================= */

  @media (max-width: 768px) {

    .guide-container {
      padding: 15px;
    }

    .guide-title {
      font-size: 18px;
      text-align: center;
    }

    /* GRID jadi lebih rapat */
    .guide-grid {
      grid-template-columns: 1fr;
      gap: 15px;
    }

    /* CARD */
    .guide-card {
      padding: 15px;
      border-radius: 14px;
    }

    /* ICON lebih kecil */
    .guide-icon {
      font-size: 24px;
    }

    /* TEXT */
    .guide-card h4 {
      font-size: 14px;
    }

    .guide-card p {
      font-size: 12px;
    }

    /* STEP number lebih kecil */
    .step-number {
      font-size: 10px;
      padding: 4px 8px;
      top: -8px;
      left: -8px;
    }
  }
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
