<!DOCTYPE html>
<html>

<head>
  <title><?= $title ?></title>
  <style>
    body {
      font-family: Arial;
      font-size: 12px
    }

    h2 {
      text-align: center
    }

    table {
      width: 100%;
      border-collapse: collapse
    }

    th,
    td {
      border: 1px solid #000;
      padding: 6px
    }

    th {
      background: #eee
    }
  </style>
</head>

<body onload="window.print()">

  <h2>LAPORAN LOG AKTIVITAS SISTEM</h2>
  <p>Tanggal Cetak: <?= date('d-m-Y H:i') ?></p>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Waktu</th>
        <th>Level</th>
        <th>Modul</th>
        <th>Aksi</th>
        <th>Pesan</th>
        <th>User</th>
        <th>IP</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($logs as $i => $log): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= $log->created_at ?></td>
          <td><?= strtoupper($log->level) ?></td>
          <td><?= $log->module ?></td>
          <td><?= $log->action ?></td>
          <td><?= $log->message ?></td>
          <td><?= $log->nama_user ?? 'System' ?></td>
          <td><?= $log->ip_address ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>

</body>

</html>
