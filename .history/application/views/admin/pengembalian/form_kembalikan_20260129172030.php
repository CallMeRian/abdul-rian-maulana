<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php if ($this->session->flashdata('fullBarang')): ?>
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
      <?= $this->session->flashdata('fullBarang') ?>
    </div>
  <?php endif; ?>
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- Content Area -->
  <div class="content-area" style="display: flex; gap: 20px;">
    <!-- Page Header -->
    <div class="page-header with-actions">
      <!-- <div>
        <h1>Denda woi</h1>
        <p>kon</p>
      </div> -->
    </div>
    <!-- Filter dan Kontrol -->
    <div class="form-card ">
      <form action="<?= base_url('pengembalian/simpan_kembalian') ?>" method="post">
        <input type="hidden" name="peminjaman_id"
          value="<?= $peminjaman->id ?>">
        <h3>Denda</h3>
        <div class="denda-preview" style="
          background:#f9fafb;
          border:1px dashed #ccc;
          padding:12px;
          border-radius:10px;
          margin-bottom:16px;">
          <strong>Total Denda:</strong>
          <div style="font-size:20px;font-weight:700" id="totalDenda">
            Rp 0
          </div>
          <div style="font-size:13px;margin-top:6px;color:#555">
            Telat: <span id="dendaTelat">Rp 0</span><br>
            Rusak: <span id="dendaRusak">Rp 0</span><br>
            Hilang: <span id="dendaHilang">Rp 0</span>
          </div>
        </div>
        <!-- TELAT -->
        telat:
        <input type="number" id="telat" value="<?= $estimasi_telat ?>" readonly>
        <!-- RUSAK -->
        Kondisi Saat Dikembalikan:
        <select name="kondisi_akhir" id="rusakLevel" required>
          <option value="baik">Baik</option>
          <option value="ringan">Rusak Ringan</option>
          <option value="sedang">Rusak Sedang</option>
          <option value="berat">Rusak Berat</option>
        </select>

        <!-- HILANG -->
        <div style="margin-top:10px;">
          Jumlah Barang Hilang:
          <input type="number"
            name="jumlah_hilang"
            id="jumlahHilang"
            value="0"
            min="0">
        </div>




        <button type="submit" class="btn-primary">
          Simpan Pengembalian
        </button>

      </form>

    </div>
    <div class="form-card ">
      <form action="<?= base_url('pengembalian/simpan_kembalian') ?>" method="post">
        <input type="hidden" name="peminjaman_id"
          value="<?= $peminjaman->id ?>">
        <h3>Denda</h3>
        <div class="denda-preview" style="
          background:#f9fafb;
          border:1px dashed #ccc;
          padding:12px;
          border-radius:10px;
          margin-bottom:16px;">
          <strong>Total Denda:</strong>
          <div style="font-size:20px;font-weight:700" id="totalDenda">
            Rp 0
          </div>
          <div style="font-size:13px;margin-top:6px;color:#555">
            Telat: <span id="dendaTelat">Rp 0</span><br>
            Rusak: <span id="dendaRusak">Rp 0</span><br>
            Hilang: <span id="dendaHilang">Rp 0</span>
          </div>
        </div>
        <!-- TELAT -->
        telat:
        <input type="number" id="telat" value="<?= $estimasi_telat ?>" readonly>
        <!-- RUSAK -->
        Kondisi Saat Dikembalikan:
        <select name="kondisi_akhir" id="rusakLevel" required>
          <option value="baik">Baik</option>
          <option value="ringan">Rusak Ringan</option>
          <option value="sedang">Rusak Sedang</option>
          <option value="berat">Rusak Berat</option>
        </select>

        <!-- HILANG -->
        <div style="margin-top:10px;">
          Jumlah Barang Hilang:
          <input type="number"
            name="jumlah_hilang"
            id="jumlahHilang"
            value="0"
            min="0">
        </div>




        <button type="submit" class="btn-primary">
          Simpan Pengembalian
        </button>

      </form>

    </div>



  </div>
</main>
<script>
  const telat = document.getElementById('telat');
  const rusakLevel = document.getElementById('rusakLevel');
  const jumlahHilang = document.getElementById('jumlahHilang');

  const dendaTelat = document.getElementById('dendaTelat');
  const dendaRusak = document.getElementById('dendaRusak');
  const dendaHilang = document.getElementById('dendaHilang');
  const totalDenda = document.getElementById('totalDenda');

  const DENDA_TELAT_PER_HARI = 5000;
  const DENDA_HILANG = 100000;

  const mapRusak = {
    baik: 0,
    ringan: 20000,
    sedang: 50000,
    berat: 100000
  };

  function formatRupiah(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
  }

  function hitungDenda() {
    const hariTelat = parseInt(telat.value) || 0;
    const kondisi = rusakLevel.value;
    const qtyHilang = parseInt(jumlahHilang.value) || 0;

    const telatDenda = hariTelat * DENDA_TELAT_PER_HARI;
    const rusakDenda = mapRusak[kondisi] || 0;
    const hilangDenda = qtyHilang * DENDA_HILANG;

    const total = telatDenda + rusakDenda + hilangDenda;

    dendaTelat.innerText = formatRupiah(telatDenda);
    dendaRusak.innerText = formatRupiah(rusakDenda);
    dendaHilang.innerText = formatRupiah(hilangDenda);
    totalDenda.innerText = formatRupiah(total);
  }

  rusakLevel.addEventListener('change', hitungDenda);
  jumlahHilang.addEventListener('input', hitungDenda);

  hitungDenda();
</script>
<?php $this->load->view('admin/layout/footer'); ?>
