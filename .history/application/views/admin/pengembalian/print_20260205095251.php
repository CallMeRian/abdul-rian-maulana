<!DOCTYPE html>
<html>

<head>
  <title>Laporan Pengembalian</title>
</head>

<body onload="window.print()">

  <h2 align="center">LAPORAN PENGEMBALIAN ALAT</h2>

  <table border="1" width="100%" cellspacing="0" cellpadding="6">
    <tr>
      <th>No</th>
      <th>Peminjam</th>
      <th>Alat</th>
      <th>Tgl Pinjam</th>
      <th>Tgl Kembali</th>
      <th>Denda</th>
    </tr>

    <?php $no = 1;
    foreach ($pengembalian as $p): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $p->nama_user ?></td>
        <td><?= $p->nama_alat ?></td>
        <td><?= $p->tgl_pinjam ?></td>
        <td><?= $p->tgl_kembali ?></td>
        <td><?= $p->denda ?? '-' ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

</body>

</html>
