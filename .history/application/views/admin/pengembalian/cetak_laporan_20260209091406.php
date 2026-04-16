<!DOCTYPE html>
<html>

<head>
  <title><?= $title ?></title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
    }

    h2 {
      text-align: center;
      margin-bottom: 4px;
    }

    .sub {
      text-align: center;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 6px;
      text-align: center;
    }

    th {
      background: #f2f2f2;
    }
  </style>
</head>

<body onload="window.print()">

  <h2>LAPORAN PENGEMBALIAN ALAT</h2>
  <div class="sub">Tanggal cetak: <?= date('d-m-Y') ?></div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Peminjam</th>
        <th>Alat</th>
        <th>Kode Alat</th>
        <th>Jumlah</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($laporan)): ?>
        <tr>
          <td colspan="7">Tidak ada data</td>
        </tr>
      <?php else: ?>
        <?php $no = 1;
        foreach ($laporan as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row->nama_peminjam ?></td>
            <td><?= $row->nama_alat ?></td>
            <td><?= $row->kode_alat ?></td>
            <td><?= $row->jumlah ?></td>
            <td><?= date('d-m-Y', strtotime($row->tanggal_pinjam)) ?></td>
            <td><?= date('d-m-Y', strtotime($row->tanggal_kembali_real)) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

</body>

</html>
