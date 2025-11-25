<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Data Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="mb-3">Data Pembayaran</h2>
  <p class="text-muted">Daftar semua transaksi yang masuk dari form pembayaran.</p>

  <?php if (empty($payments)): ?>
    <div class="alert alert-info">Belum ada data pembayaran.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>Aplikasi</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
        <?php $no = 1; ?>
        <?php foreach ($payments as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($row['app_name']) ?></td>
            <td><?= esc($row['email']) ?></td>
            <td><?= esc($row['hp']) ?></td>
            <td><?= esc($row['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
