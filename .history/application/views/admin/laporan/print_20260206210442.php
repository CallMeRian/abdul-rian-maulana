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

<body>

  <h3><?= $title ?></h3>

  <table border="1" width="100%" cellpadding="5">
    <tr>
      <th>Tanggal</th>
      <th>Alat</th>
      <th>Peminjam</th>
      <th>Kondisi</th>
      <th>Denda</th>
    </tr>

    <?php foreach ($laporan as $r): ?>
      <tr>
        <td><?= $r->tanggal_kembali ?></td>
        <td><?= $r->nama_alat ?></td>
        <td><?= $r->peminjam ?></td>
        <td><?= $r->kondisi ?></td>
        <td><?= number_format($r->denda) ?></td>
      </tr>
    <?php endforeach ?>
  </table>

  <script>
    window.print();
  </script>


</body>


</html>
