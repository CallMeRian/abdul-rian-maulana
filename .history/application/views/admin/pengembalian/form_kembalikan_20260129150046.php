<?php $this->load->view('admin/layout/header'); ?>
<?php $this->load->view('admin/layout/sidebar'); ?>
<!-- Main Content -->
<main class="main-content">
  <?php $this->load->view('admin/layout/topbar'); ?>

  <!-- Content Area -->
  <div class="content-area">
    <!-- Page Header -->
    <div class="page-header with-actions">
      <div>
        <h1>Denda woi</h1>
        <p>kon</p>
      </div>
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
          <option value="hilang">Hilang</option>
        </select>

        <!-- JUMLAH BARANG HILANG -->
        <div id="hilangWrapper" style="display:none;margin-top:10px;">
          Jumlah Barang Hilang:
          <input type="number"
            name="jumlah_hilang"
            id="jumlahHilang"
            value="1"
            min="1">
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
  const hilangWrapper = document.getElementById('hilangWrapper');

  const dendaTelat = document.getElementById('dendaTelat');
  const dendaRusak = document.getElementById('dendaRusak');
  const dendaHilang = document.getElementById('dendaHilang');
  const totalDenda = document.getElementById('totalDenda');

  const mapRusak = {
    baik: 0,
    ringan: 20000,
    sedang: 50000,
    berat: 100000
  };

  const DENDA_HILANG = 100000;

  function formatRupiah(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
  }

  function hitungDenda() {
    const telatVal = parseInt(telat.value) || 0;
    const kondisi = rusakLevel.value;
    const qtyHilang = parseInt(jumlahHilang?.value) || 0;

    let telatDenda = 0;
    let rusakDenda = 0;
    let hilangDenda = 0;

    if (kondisi === 'hilang') {
      hilangWrapper.style.display = 'block';
      hilangDenda = qtyHilang * DENDA_HILANG;
    } else {
      hilangWrapper.style.display = 'none';
      telatDenda = telatVal;
      rusakDenda = mapRusak[kondisi] || 0;
    }

    const total = telatDenda + rusakDenda + hilangDenda;

    dendaTelat.innerText = formatRupiah(telatDenda);
    dendaRusak.innerText = formatRupiah(rusakDenda);
    dendaHilang.innerText = formatRupiah(hilangDenda);
    totalDenda.innerText = formatRupiah(total);
  }

  rusakLevel.addEventListener('change', hitungDenda);
  jumlahHilang?.addEventListener('input', hitungDenda);

  hitungDenda();
</script>
