<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <title>Product Detail</title>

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

  <!-- ***** Header Area Start (SAMA SEPERTI HOME) ***** -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- Logo -->
            <a href="<?= site_url('/') ?>" class="logo">
              <img src="<?= base_url('assets/logo pbw/logo-prem.png') ?>" alt="" style="width: 120px;">
            </a>
            <span class="brand-text">MyPremiumApps</span>
            <!-- Menu -->
            <ul class="nav">
              <li><a href="<?= site_url('/') ?>">Home</a></li>
              <li><a href="<?= site_url('shop') ?>">Our Shop</a></li>
              <li><a href="<?= site_url('contact') ?>">Contact Us</a></li>
              <li><a href="<?= site_url('bayar') ?>">Sign In</a></li>
            </ul>
            <a class='menu-trigger'>
              <span>Menu</span>
            </a>
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <!-- TITLE / BREADCRUMB -->
  <div class="page-heading header-text">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <span class="breadcrumb">
            <a href="<?= site_url('/') ?>">Home</a> > 
            <a href="<?= site_url('shop') ?>">Shop</a> > 
            <span id="product-title">Product Name</span>
          </span>
          <h2 id="product-name-heading">Product Name</h2>
        </div>
      </div>
    </div>
  </div>

  <!-- PRODUCT SECTION -->
  <div class="single-product section">
    <div class="container">
      <div class="row">

        <div class="col-lg-6">
          <div class="left-image">
            <img id="product-image" src="" alt="">
          </div>
        </div>

        <div class="col-lg-6 align-self-center">
          <h4 id="product-name">Product Name</h4>
          <span class="price" id="product-price"></span>
          <p id="product-short"></p>

          <a id="bayarBtn" class="btn main-border-button mt-3" style="background:#0d6efd; border:none; color:#fff;">
            Bayar 
          </a>

          <div class="sep"></div>
        </div>

      </div>
    </div>
  </div>

  <!-- DESCRIPTION SECTION -->
  <div class="more-info">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="tabs-content">

            <ul class="nav nav-tabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                        data-bs-target="#description" type="button">Description</button>
              </li>
            </ul>

            <div class="tab-content">
              <div class="tab-pane fade show active" id="description">
                <p id="product-description"></p>
              </div>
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

  <!-- SCRIPTS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/custom.js') ?>"></script>

  <!-- SCRIPT PRODUK DINAMIS -->
  <script>
    const BASE_URL = "<?= base_url() ?>";
    const BAYAR_URL_BASE = "<?= site_url('bayar') ?>";

    const products = {
      netflix: {
        name: "Netflix",
        title: "Netflix",
        image: "assets/logo pbw/netflix.jpg",
        price: "Rp 30.000 / bulan",
        short: "Netflix tempat nonton film & series terbaik.",
        description: "Netflix adalah layanan streaming global dengan ribuan film & series."
      },
      canva: {
        name: "Canva",
        title: "Canva",
        image: "assets/logo pbw/canva.jpg",
        price: "Rp 20.000 / bulan",
        short: "Rasakan kekuatan menjadi desainer tanpa perlu skill rumit.",
        description: "Ribuan template cantik, drag-and-drop super gampang, cocok untuk presentasi dan konten sosmed."
      },
      capcut: {
        name: "Capcut",
        title: "Capcut",
        image: "assets/logo pbw/capcut.jpg",
        price: "Rp 15.000 / bulan",
        short: "Aplikasi edit video populer dan mudah.",
        description: "Capcut memiliki fitur lengkap untuk editing video profesional."
      },
      youtube: {
        name: "YouTube Premium",
        title: "YouTube",
        image: "assets/logo pbw/yutub.jpg",
        price: "Rp 25.000 / bulan",
        short: "YouTube tanpa iklan, bebas gangguan.",
        description: "Platform hiburan & belajar gratis terbesar di dunia."
      },
      hbo: {
        name: "HBO Premium",
        title: "HBO",
        image: "assets/logo pbw/hbo.jpg",
        price: "Rp 29.000 / bulan",
        short: "Serial dan film berkualitas tinggi.",
        description: "Serial orisinal, film blockbuster, dan dokumenter eksklusif."
      },
      gdrive: {
        name: "Google Drive",
        title: "Google Drive",
        image: "assets/logo pbw/gdv.jpg",
        price: "Rp 15.000 / bulan",
        short: "Penyimpanan aman dan mudah diakses.",
        description: "Integrasi penuh dengan Gmail/Docs dan kolaborasi real-time."
      },
      chatgpt: {
        name: "ChatGPT",
        title: "ChatGPT",
        image: "assets/logo pbw/gpt.jpg",
        price: "Rp 25.000 / bulan",
        short: "Asisten AI untuk nulis, belajar, dan ide.",
        description: "Bantu nulis, coding, brainstorming, dan banyak lagi."
      },
      wetv: {
        name: "WeTV",
        title: "WeTV",
        image: "assets/logo pbw/wetv.jpg",
        price: "Rp 15.000 / bulan",
        short: "Drama Asia dan variety show.",
        description: "Cocok buat yang suka drama ongoing."
      },
      disney: {
        name: "Disney+ Hotstar",
        title: "Disney+",
        image: "assets/logo pbw/disney.jpg",
        price: "Rp 35.000 / bulan",
        short: "Dunia Marvel, Star Wars, Pixar.",
        description: "Katalog keluarga dan film-film besar."
      },
      primevideo: {
        name: "Prime Video",
        title: "Prime Video",
        image: "assets/logo pbw/prime.jpg",
        price: "Rp 30.000 / bulan",
        short: "Banyak konten original eksklusif.",
        description: "Film dan series dengan konten original yang unik."
      },
      spotify: {
        name: "Spotify",
        title: "Spotify",
        image: "assets/logo pbw/sptp.webp",
        price: "Rp 30.000 / bulan",
        short: "Streaming musik tanpa batas & tanpa iklan.",
        description: "Bisa download lagu dan dengarkan offline kapan saja."
      }
    };

    // Ambil ?app=xxxx
    const params = new URLSearchParams(window.location.search);
    const key = params.get("app");

    const p = products[key] || products.spotify;

    // Isi data ke HTML
    document.getElementById("product-title").textContent = p.title;
    document.getElementById("product-name-heading").textContent = p.name;
    document.getElementById("product-name").textContent = p.name;
    document.getElementById("product-image").src = BASE_URL + p.image;
    document.getElementById("product-price").textContent = p.price;
    document.getElementById("product-short").textContent = p.short;
    document.getElementById("product-description").textContent = p.description;

    // Arahkan tombol Bayar
    const appKey = key || "spotify";
    document.getElementById("bayarBtn").href = BAYAR_URL_BASE + "?app=" + appKey;
  </script>

</body>
</html>
