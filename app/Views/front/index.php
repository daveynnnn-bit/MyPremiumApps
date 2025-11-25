<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>Projek MyPremiumApps</title>

    <!-- Bootstrap core CSS (CDN biar gampang) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-lugx-gaming.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/animate.css') ?>">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>

  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="<?= site_url('/') ?>" class="logo">
                        <img src="<?= base_url('assets/logo pbw/logo-prem.png') ?>" alt="" style="width: 158px;">
                    </a>
                    <span class="brand-text">MyPremiumApps</span>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li><a href="<?= site_url('/') ?>" class="active">Home</a></li>
                      <li><a href="<?= site_url('shop') ?>">Our Shop</a></li>
                      <li><a href="<?= site_url('contact') ?>">Contact Us</a></li>
                      <li><a href="<?= site_url('bayar') ?>">Sign In</a></li>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <div class="main-banner">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center">
          <div class="caption header-text">
            <h2>MyPremiumApps</h2>
            <p>MyPremiumApps merupakan projek website yang kami buat untuk memenuhi tugas pemrograman web, website ini kami gunakan untuk menjual aplikasi premium. Anda bisa melihat list aplikasi yang kami jual di menu dan melakukan Sign in untuk pembelian.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- trending section -->
  <div class="section trending">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <h6>Trending</h6>
            <h2>Trending Apps</h2>
          </div>
        </div>
         <div class="col-lg-6">
    </div>

        <!-- trending apps 1 -->
        <div class="col-lg-4 col-md-6 align-self-center mb-30 trending-items adv">
          <div class="item">
            <div class="thumb">
              <a href="<?= site_url('product-details') ?>?app=netflix">
                <img src="<?= base_url('assets/logo pbw/netflix.jpg') ?>" alt="Netflix">
              </a>
              
            </div>
            <div class="down-content">
              <span class="category">Streaming</span>
              <h4>Netflix</h4>
              <h4>30k / bulan</h4>
              <a href="<?= site_url('product-details') ?>"><i class="fa fa-shopping-bag"></i></a>
            </div>
          </div>
        </div>

        <!-- trending apps 2 -->
        <div class="col-lg-4 col-md-6 align-self-center mb-30 trending-items edt">
          <div class="item">
            <div class="thumb">
              <a href="<?= site_url('product-details') ?>?app=canva">
                <img src="<?= base_url('assets/logo pbw/canva.jpg') ?>" alt="Canva">
              </a>
            </div>
            <div class="down-content">
              <span class="category">Design</span>
              <h4>Canva</h4>
              <h4> 20k / bulan</h4>
              <a href="<?= site_url('product-details') ?>"><i class="fa fa-shopping-bag"></i></a>
            </div>
          </div>
        </div>

        <!-- trending apps 3 -->
        <div class="col-lg-4 col-md-6 align-self-center mb-30 trending-items str">
          <div class="item">
            <div class="thumb">
              <a href="<?= site_url('product-details') ?>?app=spotify">
                <img src="<?= base_url('assets/logo pbw/sptp.webp') ?>" alt="Spotify">
              </a>
            </div>
            <div class="down-content">
              <span class="category">Music</span>
              <h4>Spotify</h4>
              <h4>30k / bulan</h4>
              <a href="<?= site_url('product-details') ?>"><i class="fa fa-shopping-bag"></i></a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- TOP APPS -->
  <div class="section most-played">
    <div class="container">
      <div class="row align-items-center mb-4">
        <div class="col-lg-6 col-md-6">
          <div class="section-heading">
            <h6>TOP APPS</h6>
            <h2>Often Purchased</h2>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 text-md-end text-start">
          <div class="main-button">
            <a href="<?= site_url('shop') ?>">View All</a>
          </div>
        </div>
      </div>

      <div class="row justify-content-center">

        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
          <div class="topapp-card">
            <div class="topapp-thumb">
              <img src="<?= base_url('assets/logo pbw/netflix.jpg') ?>" alt="Netflix">
            </div>
            <div class="topapp-body">
              <span class="topapp-category">Streaming</span>
              <h4 class="topapp-title">Netflix</h4>
              <a href="<?= site_url('shop') ?>" class="topapp-btn">Explore</a>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
          <div class="topapp-card">
            <div class="topapp-thumb">
              <img src="<?= base_url('assets/logo pbw/gdv.jpg') ?>" alt="Google Drive">
            </div>
            <div class="topapp-body">
              <span class="topapp-category">Storage</span>
              <h4 class="topapp-title">Google Drive</h4>
              <a href="<?= site_url('shop') ?>" class="topapp-btn">Explore</a>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
          <div class="topapp-card">
            <div class="topapp-thumb">
              <img src="<?= base_url('assets/logo pbw/sptp.webp') ?>" alt="Spotify">
            </div>
            <div class="topapp-body">
              <span class="topapp-category">Music</span>
              <h4 class="topapp-title">Spotify</h4>
              <a href="<?= site_url('shop') ?>" class="topapp-btn">Explore</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- FOOTER  -->
  <footer>
    <div class="container">
      <div class="col-lg-12">
        <p>Copyright © Kelompok 2 Gunadarma.
          <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a>
        </p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/isotope.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
  <script src="<?= base_url('assets/js/counter.js') ?>"></script>
  <script src="<?= base_url('assets/js/custom.js') ?>"></script>

  </body>
</html>
