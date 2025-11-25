<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap via CDN (biar pasti ke-load) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    * {
      font-family: "Poppins", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }
    body {
      background-color: #0d6efd;
      color: #111;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .form-container {
      background: #fff;
      border-radius: 24px;
      padding: 32px 32px 28px;
      max-width: 520px;
      width: 100%;
      box-shadow: 0 18px 45px rgba(0, 0, 0, 0.15);
    }
    .form-container h3 {
      font-weight: 600;
      text-align: center;
      margin-bottom: 4px;
    }
    .form-container small {
      display: block;
      text-align: center;
      color: #666;
      margin-bottom: 16px;
      font-size: 12px;
    }
    .btn-bayar {
      background: #0d6efd;
      color: #fff;
      font-weight: 600;
      border-radius: 999px;
      border: none;
      padding-block: 10px;
    }
    .btn-bayar:hover {
      background: #0b5ed7;
      color: #fff;
    }
    .pay-list li {
      margin-bottom: 4px;
    }
  </style>
</head>

<body>

  <div class="form-container">
    <h3>Konfirmasi Pembelian</h3>
    <small>Lengkapi data di bawah lalu kamu akan diarahkan ke WhatsApp.</small>
    <hr>

    <!-- Flash message (kalau nanti dipakai ke DB) -->
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success py-2">
        <?= session()->getFlashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger py-2">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <!-- FORM -->
    <form id="formBayar" action="<?= site_url('bayar/submit') ?>" method="post">
      <div class="mb-3">
        <label class="form-label">Aplikasi</label>
       <input type="text" id="appName" name="app_name" class="form-control" readonly>

      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nomor HP</label>
        <input type="text" id="hp" name="hp" class="form-control" placeholder="Masukkan nomor HP" required>
      </div>

      <button class="btn btn-bayar w-100 mt-3" type="submit">Lanjut Pembayaran</button>
    </form>


    <hr class="mt-4">

    <h6 class="mb-2" style="font-weight:600;">Metode Pembayaran:</h6>
    <ul class="pay-list">
      <li>OVO: 08xxxxxxxxxx</li>
      <li>DANA: 08xxxxxxxxxx</li>
      <li>QRIS: tersedia setelah submit</li>
    </ul>
  </div>

  <!-- JS Bootstrap (kalau mau dipakai komponen lain) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ========================= -->
  <!--    SCRIPT PENTING        -->
  <!-- ========================= -->
  <!-- JS Bootstrap (kalau mau dipakai komponen lain) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SCRIPT PENTING: isi nama aplikasi dari ?app= -->
<script>
  (function () {
    const input = document.getElementById('appName');
    const params = new URLSearchParams(window.location.search);
    const app = params.get("app");
    if (app) {
      input.value = app;
    }
  })();
</script>

</body>
</html>
