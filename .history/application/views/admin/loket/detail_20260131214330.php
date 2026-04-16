<?php if ($p->status == 'on_loan'): ?>
  <form method="post" action="<?= base_url('loket/proses_pengembalian/' . $p->id) ?>">
    <select name="kondisi_akhir" required>
      <option value="baik">Baik</option>
      <option value="ringan">Rusak Ringan</option>
      <option value="sedang">Rusak Sedang</option>
      <option value="berat">Rusak Berat</option>
    </select>

    <button type="submit" class="btn btn-primary">
      Proses Pengembalian
    </button>
  </form>
<?php endif; ?>
