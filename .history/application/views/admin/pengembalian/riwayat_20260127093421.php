<h3>Riwayat Pengembalian</h3>

<table class="table">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Peminjam</th>
      <th>Alat</th>
      <th>Jumlah</th>
      <th>Tgl Pinjam</th>
      <th>Tgl Kembali</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1;
    foreach ($riwayat as $r): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $r->nama ?></td>
        <td><?= $r->nama_alat ?></td>
        <td><?= $r->jumlah ?></td>
        <td><?= $r->tanggal_pinjam ?></td>
        <td><?= $r->tanggal_kembali ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
