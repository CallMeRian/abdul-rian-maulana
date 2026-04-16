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


</html>
