<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <title>MyPremiumApps</title>

  <!-- Bootstrap core CSS via CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-lugx-gaming.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/owl.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/animate.css') ?>">
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

</head>

<body>

  <!-- Preloader -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>

  <!-- HEADER -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <ul class="nav">
              <li><a href="<?= site_url('/') ?>">Home</a></li>
              <li><a href="<?= site_url('shop') ?>" class="active">Our Shop</a></li>
              <li><a href="<?= site_url('contact') ?>">Contact Us</a></li>
              <li><a href="<?= site_url('bayar') ?>">Sign In</a></li>
            </ul>
            <a class="menu-trigger"><span>Menu</span></a>
          </nav>
        </div>
      </div>
    </div>
  </header>

  <!-- TITLE -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h3>Our Shop</h3>
          <span class="breadcrumb">
            <a href="<?= site_url('/') ?>">Home</a> > Our Shop
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- SHOP SECTION -->
  <div class="section trending">
    <div class="container">

      <ul class="trending-filter">
        <li><a class="is_active" href="#!" data-filter="*">Show All</a></li>
        <li><a href="#!" data-filter=".adv">Streaming</a></li>
        <li><a href="#!" data-filter=".str">Music</a></li>
        <li><a href="#!" data-filter=".rac">Storage</a></li>
        <li><a href="#!" data-filter=".edt">Editing</a></li>
      </ul>

      <div class="row trending-box">

        <?php
        $items = [
          ['canva',      'Design',    'edt', 'Canva',          '20k / bulan', 'canva.jpg'],
          ['netflix',    'Streaming', 'adv', 'Netflix',        '30k / bulan', 'netflix.jpg'],
          ['spotify',    'Music',     'str', 'Spotify',        '30k / bulan', 'sptp.webp'],
          ['disney',     'Streaming', 'adv', 'Disney Hotstar', '35k / bulan', 'disney.jpg'],
          ['youtube',    'Streaming', 'adv', 'YouTube',        '25k / bulan', 'yutub.jpg'],
          ['wetv',       'Streaming', 'adv', 'WeTV',           '15k / bulan', 'wetv.jpg'],
          ['primevideo', 'Streaming', 'adv', 'Prime Video',    '30k / bulan', 'prime.jpg'],
          ['capcut',     'Editing',   'edt', 'Capcut',         '15k / bulan', 'capcut.jpg'],
          ['hbo',        'Streaming', 'adv', 'HBO',            '29k / bulan', 'hbo.jpg'],
          ['gdrive',     'Storage',   'rac', 'Google Drive',   '15k / bulan', 'gdv.jpg'],
        ];

        foreach ($items as $i):
        ?>
          <div class="col-lg-4 col-md-6 align-self-center mb-30 trending-items <?= $i[2] ?>">
            <div class="item">
              <div class="thumb">
                <a href="<?= site_url('product-details') ?>?app=<?= $i[0] ?>">
                  <img src="<?= base_url('assets/logo pbw/' . $i[5]) ?>" alt="<?= $i[3] ?>">
                </a>
              </div>
              <div class="down-content">
                <span class="category"><?= $i[1] ?></span>
                <h4><?= $i[3] ?></h4>
                <h4><?= $i[4] ?></h4>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © Kelompok 2 Gunadarma.</p>
      </div>
    </div>
  </footer>

  <!-- SCRIPTS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/isotope.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
  <script src="<?= base_url('assets/js/counter.js') ?>"></script>
  <script src="<?= base_url('assets/js/custom.js') ?>"></script>

</body>
</html>
