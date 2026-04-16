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
        <input type="hidden" name="denda_telat" id="inputDendaTelat">
        <input type="hidden" name="denda_rusak" id="inputDendaRusak">
        <input type="hidden" name="denda_hilang" id="inputDendaHilang">
        <input type="hidden" name="total_denda" id="inputTotalDenda">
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
        <!-- HILANG -->
        hilang:
        <input type="number" name="denda_hilang" id="hilang" value="0">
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
  const hilang = document.getElementById('hilang');

  const dendaTelat = document.getElementById('dendaTelat');
  const dendaRusak = document.getElementById('dendaRusak');
  const dendaHilang = document.getElementById('dendaHilang');
  const totalDenda = document.getElementById('totalDenda');

  const mapRusak = {
    ringan: 20000,
    sedang: 50000,
    berat: 100000
  };

  function formatRupiah(num) {
    return 'Rp ' + num.toLocaleString('id-ID');
  }

  function hitungDenda() {
    const tarifTelat = 5000;
    const hariTelat = parseInt(telat.value) || 0;
    const dendaTelatVal = hariTelat * tarifTelifTarifTelat;

    let dendaRusakVal = 0;
    let dendaHilangVal = 0;

    if (rusakLevel.value === 'hilang') {
      dendaHilangVal = 100000;
      hilang.value = 100000;
      dendaRusakVal = 0;
    } else {
      dendaRusakVal = mapRusak[rusakLevel.value] || 0;
      hilang.value = 0;
      dendaHilangVal = 0;
    }

    const total = dendaTelatVal + dendaRusakVal + dendaHilangVal;

    // PREVIEW
    dendaTelat.innerText = formatRupiah(dendaTelatVal);
    dendaRusak.innerText = formatRupiah(dendaRusakVal);
    dendaHilang.innerText = formatRupiah(dendaHilangVal);
    totalDenda.innerText = formatRupiah(total);

    // KIRIM KE SERVER (jika ada input hidden)
    if (document.getElementById('inputDendaTelat')) {
      document.getElementById('inputDendaTelat').value = dendaTelatVal;
      document.getElementById('inputDendaRusak').value = dendaRusakVal;
      document.getElementById('inputDendaHilang').value = dendaHilangVal;
      document.getElementById('inputTotalDenda').value = total;
    }
  }

  rusakLevel.addEventListener('change', hitungDenda);
  hilang.addEventListener('input', hitungDenda);

  hitungDenda(); // initial
</script>
