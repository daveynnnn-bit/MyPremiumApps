<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet" />

    <title>Contact Page</title>

    <!-- Bootstrap core CSS -->
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" />


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-lugx-gaming.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/animate.css') ?>" />
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
  </head>

  <body>

    <!-- ***** Preloader ***** -->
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

    <!-- ***** Header ***** -->
    <header class="header-area header-sticky">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <nav class="main-nav">
             

              <ul class="nav">
                <li><a href="<?= site_url('/') ?>">Home</a></li>
                <li><a href="<?= site_url('shop') ?>">Our Shop</a></li>
                <li><a href="<?= site_url('contact') ?>" class="active">Contact Us</a></li>
                <li><a href="<?= site_url('bayar') ?>">Sign In</a></li>
              </ul>

              <a class="menu-trigger"><span>Menu</span></a>
            </nav>
          </div>
        </div>
      </div>
    </header>

    <!-- ***** Heading ***** -->
    <div class="page-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <h3>Contact Us</h3>
            <span class="breadcrumb"><a href="<?= site_url('/') ?>">Home</a> > Contact Us</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ***** Contact Content ***** -->
    <div class="contact-page section">
      <div class="container">
        <div class="row">
          
          <div class="col-lg-6 align-self-center">
            <div class="left-text">
              <div class="section-heading">
                <h6>Contact Us</h6>
                <h2>Say Hello!</h2>
              </div>
              <p>
                Punya pertanyaan atau saran? Hubungi kami melalui form di samping ini atau lewat email.
                Kami akan dengan senang hati membantu Anda.
              </p>
            </div>
          </div>

          <div class="col-lg-6">

            <div class="right-content">
              <div class="row">

                <div class="col-lg-12">
                 
                </div>

                <div class="col-lg-12">
                  <!-- FORM CONTACT SIAP UNTUK CI4 -->
                  <form id="contact-form" action="<?= site_url('contact/submit') ?>" method="post">

                    <div class="row">

                      <div class="col-lg-6">
                        <fieldset>
                          <input type="text" name="name" id="name" placeholder="Your Name..." required />
                        </fieldset>
                      </div>

                      <div class="col-lg-6">
                        <fieldset>
                          <input type="text" name="surname" id="surname" placeholder="Your Surname..." required />
                        </fieldset>
                      </div>

                      <div class="col-lg-6">
                        <fieldset>
                          <input type="email" name="email" id="email" placeholder="Your E-mail..." required />
                        </fieldset>
                      </div>

                      <div class="col-lg-6">
                        <fieldset>
                          <input type="text" name="subject" id="subject" placeholder="Subject..." />
                        </fieldset>
                      </div>

                      <div class="col-lg-12">
                        <fieldset>
                          <textarea name="message" id="message" placeholder="Your Message"></textarea>
                        </fieldset>
                      </div>

                      <div class="col-lg-12">
                        <fieldset>
                          <button type="submit" id="form-submit" class="orange-button">
                            Send Message Now
                          </button>
                        </fieldset>
                      </div>

                    </div>
                  </form>
                </div>

              </div>
            </div>

          </div>

        </div>
      </div>
    </div>

    <!-- ***** Footer ***** -->
    <footer>
      <div class="container">
        <div class="col-lg-12">
          <p>Copyright © 2048 Lugx Gaming Company.
             <a href="https://templatemo.com" target="_blank">TemplateMo</a></p>
        </div>
      </div>
    </footer>

    <!-- Scripts -->
      <script src="<?= base_url('assets/jquery/jquery.min.js') ?>"></script>
      <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
      <script src="<?= base_url('assets/js/isotope.min.js') ?>"></script>
      <script src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
      <script src="<?= base_url('assets/js/counter.js') ?>"></script>
      <script src="<?= base_url('assets/js/custom.js') ?>"></script>


  </body>
</html>
