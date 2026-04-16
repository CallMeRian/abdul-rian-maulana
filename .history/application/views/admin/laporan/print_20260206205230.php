<body onload="window.print()">

  <h3 style="text-align:center">
    LAPORAN PETUGAS
  </h3>

  <table border="1" width="100%" cellspacing="0" cellpadding="6">
    <tr>
      <th>No</th>
      <th>Tanggal</th>
      <th>Modul</th>
      <th>Aksi</th>
      <th>Pesan</th>
    </tr>

    <?php foreach ($logs as $i => $l): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= $l->created_at ?></td>
        <td><?= $l->module ?></td>
        <td><?= $l->action ?></td>
        <td><?= $l->message ?></td>
      </tr>
    <?php endforeach ?>
  </table>

</body>
