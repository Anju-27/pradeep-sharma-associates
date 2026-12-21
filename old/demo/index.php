<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description"
    content="Pradeep Sharma Architects Pvt. Ltd. creates thoughtful residential, commercial, institutional and interior spaces shaped around people, purpose and place.">

  <!-- Site Title -->
  <title>PSA :: Home</title>

  <!-- Place favicon.ico in the root directory -->
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

  <!-- CSS here -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/fontawesome.min.css">
  <link rel="stylesheet" href="assets/css/venobox.min.css">
  <link rel="stylesheet" href="assets/css/odometer.min.css">
  <link rel="stylesheet" href="assets/css/nice-select.css">
  <link rel="stylesheet" href="assets/css/carouselTicker.css">
  <link rel="stylesheet" href="assets/css/animation.css">
  <link rel="stylesheet" href="assets/css/swiper.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <style>
    .video-area-wrap,
    .project-text,
    .team-section,
    .blog-section,
    .skill-section,
    .slider-section .slider-text,
    .slider-section .bottom-content,
    .counter-section .counter-item p,
    .award-section .award-item .number {
      display: none !important;
    }

    .slider-section .banner-summary {
      max-width: 680px;
      margin: 24px auto 0;
      color: rgba(255, 255, 255, 0.88);
      font-size: 18px;
      line-height: 1.7;
    }

    .slider-section .section-title {
      font-size: 70px;
      line-height: 1.08;
    }

    .slider-section .section-title .banner-line {
      color: inherit;
      white-space: nowrap;
    }

    .slider-section .section-title .banner-line-accent {
      color: var(--tl-color-theme-primary);
      white-space: nowrap;
    }

    @media (max-width: 991px) {
      .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title {
        font-size: 40px !important;
        line-height: 1.1 !important;
      }

      .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title br {
        display: block !important;
      }
    }

    @media (max-width: 767px) {
      .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title {
        font-size: 30px !important;
        line-height: 1.1 !important;
      }
    }

    @media (max-width: 420px) {
      .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title {
        font-size: 27px !important;
      }
    }

    @media (min-width: 992px) {

      .header-right-wrap .search-icon,
      .header-right-wrap .sidebar-icon {
        display: none !important;
      }
    }

    .newsletter-section .newsletter-wrap .section-title {
      font-size: 64px;
      line-height: 1.08;
    }

    @media (max-width: 767px) {
      .newsletter-section .newsletter-wrap .section-title {
        font-size: 42px;
      }
    }

    .home-gallery-section .gallary-inner-top>[class*="col-"] {
      display: flex;
    }

    .home-gallery-section {
      background-image: url("assets/img/shapes/newsletter-shape.png");
      background-repeat: no-repeat;
      background-position: center;
      background-size: cover;
    }

    .home-gallery-section .gallary-inner-item-2,
    .home-gallery-section .gallary-inner-item-2 a {
      display: block;
      width: 100%;
      overflow: hidden;
      border-radius: 24px;
    }

    .home-gallery-section .gallary-inner-top>.col-lg-6>.gallary-inner-item-2 a,
    .home-gallery-section .gallary-inner-top>.col-lg-6>.gallary-inner-item-2 img {
      width: 100%;
      height: 660px;
      object-fit: cover;
    }

    .home-gallery-section .gallary-inner-items {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 30px;
      width: 100%;
    }

    .home-gallery-section .gallary-inner-items .gallary-inner-item-2 a,
    .home-gallery-section .gallary-inner-items .gallary-inner-item-2 img {
      width: 100%;
      height: 315px;
      object-fit: cover;
    }

    @media (max-width: 767px) {
      .home-gallery-section .gallary-inner-top {
        row-gap: 30px;
      }

      .home-gallery-section .gallary-inner-top>.col-lg-6>.gallary-inner-item-2 a,
      .home-gallery-section .gallary-inner-top>.col-lg-6>.gallary-inner-item-2 img {
        height: 420px;
      }

      .home-gallery-section .gallary-inner-items {
        gap: 20px;
      }

      .home-gallery-section .gallary-inner-items .gallary-inner-item-2 a,
      .home-gallery-section .gallary-inner-items .gallary-inner-item-2 img {
        height: 220px;
      }
    }

    .antra-swiper-wrapper .swiper-slide .banner-process-caption {
      width: 100%;
      padding: 0 16px 32px;
      transform: translateY(52px);
    }

    .antra-swiper-wrapper .swiper-slide .banner-process-caption .number {
      font-size: 24px;
    }

    .antra-swiper-wrapper .swiper-slide .banner-process-caption .banner-process-title {
      width: 100%;
      max-width: 390px;
      font-size: 20px;
      line-height: 1.2;
      padding: 10px 0;
    }

    .antra-swiper-wrapper .swiper-slide .banner-process-caption .banner-process-content {
      width: 100%;
      max-width: 390px;
      font-size: 14px;
      line-height: 1.5;
    }

    @media (min-width: 993px) {
      .antra-swiper-wrapper .swiper-slide .banner-process-caption .banner-process-title br {
        display: none;
      }
    }

    @media (max-width: 767px) {
      .antra-swiper-wrapper .swiper-slide .banner-process-caption {
        padding: 0 16px 26px;
      }

      .antra-swiper-wrapper .swiper-slide .banner-process-caption .banner-process-title {
        font-size: 18px;
      }

      .antra-swiper-wrapper .swiper-slide .banner-process-caption .banner-process-content {
        font-size: 13px;
      }
    }

    .counter-section .heading-space {
      flex-wrap: nowrap;
      align-items: center;
      gap: 50px;
    }

    .counter-section .heading-space .section-heading {
      flex: 0 0 48%;
      max-width: 48%;
    }

    .counter-section .heading-space .counter-top-img {
      flex: 1 1 52%;
      max-width: 52%;
    }

    .counter-section .counter-top-img img {
      display: block;
      width: 100% !important;
      height: 450px !important;
      object-fit: cover;
      border-radius: 140px 24px 24px 24px;
    }

    @media (max-width: 991px) {
      .counter-section .heading-space {
        flex-wrap: wrap;
      }

      .counter-section .heading-space .section-heading,
      .counter-section .heading-space .counter-top-img {
        flex: 0 0 100%;
        max-width: 100%;
      }

      .counter-section .counter-top-img img {
        height: 360px !important;
        border-radius: 70px 20px 20px 20px;
      }
    }
  </style>
</head>

<body>

  <?php include("inc/header.php"); ?>

  <div id="antra-smooth-wrapper">
    <div id="antra-smooth-content">

      <section class="slider-section overflow-hidden">
        <div class="antra-slider slider-2 swiper-container">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="slider-item">
                <div class="bg-img" data-background="assets/image/gallery/g17.png"></div>
                <div class="slider-text"><span>Interior</span></div>
                <div class="container slider-container">
                  <div class="slider-content-wrap">
                    <div class="slider-content">
                      <div class="section-heading white-content text-center align-items-center">
                        <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms"
                          data-duration="1400ms">Architecture &amp; Design
                        </h4>
                        <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms"
                          data-duration="1400ms"><span class="banner-line">Designing Timeless</span><br>
                          <span class="banner-line-accent">Architecture</span>
                        </h2>
                        <p class="banner-summary" data-animation="antra-fadeInUp" data-delay="1300ms"
                          data-duration="1400ms">Thoughtful architecture
                          that balances modern aesthetics, practical planning and lasting
                          value.</p>
                      </div>
                      <div class="bottom-content">
                        <div class="antra-desc" data-animation="antra-fadeInUp" data-delay="1000ms"
                          data-duration="1400ms">
                          <div class="desc-img"><img src="assets/image/about/a1.png" alt="thumb"></div>
                          <p>Transform your vision into reality with our innovative designs,
                            creating modern spaces that blend functionality, aesthetics, and
                            sustainability.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slider-item">
                <div class="bg-img" data-background="assets/image/gallery/g18.png"></div>
                <div class="slider-text"><span>Interior</span></div>
                <div class="container slider-container">
                  <div class="slider-content-wrap">
                    <div class="slider-content">
                      <div class="section-heading white-content text-center align-items-center">
                        <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms"
                          data-duration="1400ms">Architecture &amp; Design
                        </h4>
                        <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms"
                          data-duration="1400ms"><span class="banner-line">Building Dreams</span><br>
                          <span class="banner-line-accent">with Excellence</span>
                        </h2>
                        <p class="banner-summary" data-animation="antra-fadeInUp" data-delay="1300ms"
                          data-duration="1400ms">From residential spaces
                          to commercial landmarks, we turn ambitious ideas into well-crafted
                          environments.</p>
                      </div>
                      <div class="bottom-content">
                        <div class="antra-desc" data-animation="antra-fadeInUp" data-delay="1000ms"
                          data-duration="1400ms">
                          <div class="desc-img"><img src="assets/image/about/a2.png" alt="thumb"></div>
                          <p>Transform your vision into reality with our innovative designs,
                            creating modern spaces that blend functionality, aesthetics, and
                            sustainability.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slider-item">
                <div class="bg-img" data-background="assets/image/pro/p6.png"></div>
                <div class="slider-text"><span>Architecture</span></div>
                <div class="container slider-container">
                  <div class="slider-content-wrap">
                    <div class="slider-content">
                      <div class="section-heading white-content text-center align-items-center">
                        <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms"
                          data-duration="1400ms">Architecture &amp; Design
                        </h4>
                        <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms"
                          data-duration="1400ms"><span class="banner-line">Where Vision</span><br>
                          <span class="banner-line-accent">Meets Design</span>
                        </h2>
                        <p class="banner-summary" data-animation="antra-fadeInUp" data-delay="1300ms"
                          data-duration="1400ms">Pradeep Sharma Architects
                          Pvt. Ltd. creates sustainable spaces shaped around people, purpose
                          and place.</p>
                      </div>
                      <div class="bottom-content">
                        <div class="antra-desc" data-animation="antra-fadeInUp" data-delay="1000ms"
                          data-duration="1400ms">
                          <div class="desc-img"><img src="assets/image/about/a15.png" alt="thumb"></div>
                          <p>Transform your vision into reality with modern, sustainable and
                            high-quality architectural design.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="slider-navigation">
            <div class="swiper-nav swiper-prev"><i class="fa-regular fa-arrow-left"></i></div>
            <div class="swiper-nav swiper-next"><i class="fa-regular fa-arrow-right"></i></div>
          </div>
        </div>
      </section>
      <!-- ./ slider-section -->

      <section class="about-section-2 pt-130 pb-130 tl-bg-color">
        <div class="shape-1"><img src="assets/img/shapes/about-shape-1.png" alt="shape"></div>
        <div class="container container-2">
          <div class="row about-wrap-2">
            <div class="col-lg-8">
              <div class="about-content-left slide-anim" data-delay="0.3" data-offset="100" data-direction="left">
                <div class="section-heading">
                  <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                    data-stagger="0.03">About Us</h4>
                  <h2 class="section-title cursor-effect title-2">Who <span>We Are</span></h2>
                </div>
                <div class="about-counter-wrap">
                  <div class="counter-content">
                    <h3 class="title"><span class="odometer" data-count="26">0</span></h3>
                    <p>Years of <br> experience</p>
                  </div>
                  <div class="counter-img">
                    <img src="assets/image/about/a13.png" alt="counter">
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="about-content-right slide-anim" data-delay="0.3" data-offset="100" data-direction="right">
                <div class="about-img-1">
                  <img src="assets/image/about/a14.png" alt="about">
                </div>
                <div class="about-desc">
                  <p>Pradeep Sharma Architects Pvt. Ltd. is dedicated to creating modern, sustainable,
                    and high-quality architectural designs that bring every vision to life.</p>
                  <div class="about-btn">
                    <a href="about.php" class="tl-primary-btn">More About Us <span class="icon"><i
                          class="fa-regular fa-arrow-right"></i></span></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ about-section -->

      <section class="service-section-2 bg-grey pt-130 pb-130 overflow-hidden fade-wrapper">
        <div class="container container-2">
          <div class="row section-heading-wrap fade-top">
            <div class="shape"><img src="assets/img/shapes/section-heading.png" alt="shape"></div>
            <div class="col-lg-4 col-md-12">
              <div class="section-heading mb-0">
                <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                  data-stagger="0.03">Our Services</h4>
              </div>
            </div>
            <div class="col-lg-8 col-md-12">
              <div class="section-heading section-heading-2 mb-0">
                <h2 class="section-title cursor-effect title-2">What <span>We Do</span></h2>
              </div>
            </div>
          </div>
          <div class="service-carousel swiper fade-top">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="service-item-2">
                  <div class="service-thumb">
                    <img src="assets/image/pro/p1.png" alt="service">
                    <span class="number">01</span>
                  </div>
                  <div class="service-content">
                    <h5 class="title"><a href="service.php">Contemporary Residence
                        Design</a></h5>
                    <p>A bold modern home shaped through exposed concrete, deep balconies, shaded
                      glazing and carefully balanced geometric forms.</p>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="service-item-2">
                  <div class="service-thumb">
                    <img src="assets/image/pro/p2.png" alt="service">
                    <span class="number">02</span>
                  </div>
                  <div class="service-content">
                    <h5 class="title"><a href="service.php">Glass Pavilion Design</a></h5>
                    <p>An open community pavilion combining a sweeping roof, transparent façades,
                      landscaped courts and welcoming social spaces.</p>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="service-item-2">
                  <div class="service-thumb">
                    <img src="assets/image/pro/p3.png" alt="service">
                    <span class="number">03</span>
                  </div>
                  <div class="service-content">
                    <h5 class="title"><a href="service.php">Shopping &amp; Entertainment
                        Centre</a></h5>
                    <p>A vibrant commercial destination featuring curved glass volumes, distinctive
                      façades and highly visible street-level retail.</p>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="service-item-2">
                  <div class="service-thumb">
                    <img src="assets/image/pro/p4.png" alt="service">
                    <span class="number">04</span>
                  </div>
                  <div class="service-content">
                    <h5 class="title"><a href="service.php">Corporate Office Design</a>
                    </h5>
                    <p>A contemporary workplace defined by efficient planning, expressive curved
                      forms, screened glazing and a professional entrance.</p>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="service-item-2">
                  <div class="service-thumb">
                    <img src="assets/image/pro/p5.png" alt="service">
                    <span class="number">05</span>
                  </div>
                  <div class="service-content">
                    <h5 class="title"><a href="service.php">Urban Retail Mall Design</a>
                    </h5>
                    <p>A multi-level shopping destination designed with illuminated storefronts,
                      strong corner visibility and an inviting public frontage.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ service-section -->


      <section class="counter-section pt-130 pb-130 bg-white fade-wrapper">
        <div class="container container-2">
          <div class="heading-space mb-80">
            <div class="section-heading mb-0 slide-anim" data-delay="0.3" data-offset="100" data-direction="left">
              <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                data-stagger="0.03">Why Choose Us</h4>
              <h2 class="section-title cursor-effect title-2">Why <span>Choose Us</span></h2>
              <p>With over two decades of experience, we create thoughtful, sustainable spaces through
                creative design, quality execution and transparent collaboration.</p>
              <p>From concept to completion, our team carefully balances functionality, aesthetics, budget
                and timelines to deliver architecture with lasting value.</p>
            </div>
            <div class="counter-top-img slide-anim" data-delay="0.3" data-offset="100" data-direction="right">
              <img src="assets/image/about/a5.png" alt="Why choose our architectural design services">
            </div>
          </div>
          <div class="row gy-5 fade-wrapper">
            <div class="col-lg-3 col-md-6 fade-top">
              <div class="counter-item">
                <h3 class="title"><span class="odometer" data-count="26">0</span><span class="icon">+</span></h3>
                <h4 class="sub-title">Years experience</h4>
                <p>Experience across thoughtful planning,<br>design and project coordination.</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-top">
              <div class="counter-item">
                <h3 class="title"><span class="odometer" data-count="189">0</span><span class="icon">+</span></h3>
                <h4 class="sub-title">Projects completed</h4>
                <p>A growing portfolio across residential,<br>commercial and institutional sectors.</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-top">
              <div class="counter-item">
                <h3 class="title"><span class="odometer" data-count="265">0</span><span class="icon">+</span></h3>
                <h4 class="sub-title">Design Collaborations</h4>
                <p>Working with specialist consultants to<br>deliver coordinated project outcomes.</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6 fade-top">
              <div class="counter-item">
                <h3 class="title"><span class="odometer" data-count="328">0</span><span class="icon">+</span></h3>
                <h4 class="sub-title">Design Commitments</h4>
                <p>Function, identity, sustainability and<br>buildability guide every proposal.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ counter-section -->

      <section class="project-section-2 bg-grey pt-130 overflow-hidden">
        <div class="shape-1"><img src="assets/img/shapes/project-shape-2.png" alt="shape"></div>
        <div class="container container-2">
          <div class="section-heading text-center align-items-center">
            <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
              data-stagger="0.03">Our Projects</h4>
            <h2 class="section-title cursor-effect title-2">Our <span>Portfolio</span></h2>
            <p>From elegant homes to commercial landmarks, every project reflects our commitment to
              excellence and innovation.</p>
          </div>
          <div class="project-item-wrap-2">
            <div class="project-item-2 antra-hover-view">
              <div class="project-thumb">
                <img src="assets/image/about/a6.png" alt="Modern corporate business campus">
                <ul>
                  <li>Institutional</li>
                  <li>Business Campus</li>
                </ul>
              </div>
              <div class="project-content">
                <h3 class="title">Corporate Convention <br> Centre</h3>
                <p>Institutional Architecture <br> Contemporary Design</p>
              </div>
            </div>
            <div class="project-item-2 antra-hover-view">
              <div class="project-thumb"><img src="assets/image/pro/p7.png" alt="project">
                <ul>
                  <li>Commercial</li>
                  <li>Retail &amp; Office</li>
                </ul>
              </div>
              <div class="project-content">
                <h3 class="title">Urban Retail &amp; <br> Business Centre</h3>
                <p>Mixed-Use Development <br> Smart Planning</p>
              </div>
            </div>
            <div class="project-item-2 antra-hover-view">
              <div class="project-thumb"><img src="assets/image/pro/p8.png" alt="project">
                <ul>
                  <li>Residential</li>
                  <li>Apartments</li>
                </ul>
              </div>
              <div class="project-content">
                <h3 class="title">Contemporary Apartment <br> Community</h3>
                <p>Residential Architecture <br> Community Living</p>
              </div>
            </div>
            <div class="project-item-2 antra-hover-view">
              <div class="project-thumb"><img src="assets/image/pro/p9.png" alt="project">
                <ul>
                  <li>Commercial</li>
                  <li>Retail Complex</li>
                </ul>
              </div>
              <div class="project-content">
                <h3 class="title">Corporate Retail <br> Complex</h3>
                <p>Commercial Architecture <br> Integrated Design</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ project-section -->

      <section class="award-section bg-grey pb-140 fade-wrapper">
        <div class="bg-shape"><img src="assets/img/shapes/team-bg-shape-1.png" alt="shape"></div>
        <div class="container container-2">
          <div class="row section-heading-wrap fade-top">
            <div class="shape"><img src="assets/img/shapes/section-heading.png" alt="shape"></div>
            <div class="col-lg-4 col-md-12">
              <div class="section-heading mb-0">
                <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                  data-stagger="0.03">Vision</h4>
              </div>
            </div>
            <div class="col-lg-8 col-md-12">
              <div class="section-heading section-heading-2 mb-0">
                <h2 class="section-title cursor-effect title-2">Our <span>Vision</span></h2>
                <p>To create inspiring spaces that combine creativity, functionality, and
                  sustainability.</p>
              </div>
            </div>
          </div>
          <div class="row award-wrap">
            <div class="col-lg-5">
              <div class="award-img slide-anim" data-delay="0.3" data-offset="100" data-direction="left">
                <img src="assets/image/gallery/g2.png" alt="img">
              </div>
            </div>
            <div class="col-lg-7">
              <div class="award-item-list slide-anim" data-delay="0.3" data-offset="100" data-direction="right">
                <div class="award-item" data-img="assets/image/gallery/g2.png">
                  <div class="left-content">
                    <h3 class="title">Corporate Office Complex</h3>
                  </div>
                  <div class="mid-content">
                    <span>Commercial Architecture</span>
                  </div>
                </div>
                <div class="award-item" data-img="assets/image/gallery/g3.png">
                  <div class="left-content">
                    <h3 class="title">Modern Business Center</h3>
                  </div>
                  <div class="mid-content">
                    <span>Office Architecture</span>
                  </div>
                </div>
                <div class="award-item" data-img="assets/image/gallery/g4.png">
                  <div class="left-content">
                    <h3 class="title">Contemporary Civic Center</h3>
                  </div>
                  <div class="mid-content">
                    <span>Institutional Architecture</span>
                  </div>
                </div>
                <div class="award-item" data-img="assets/image/gallery/g5.png">
                  <div class="left-content">
                    <h3 class="title">Retail &amp; Commercial Complex</h3>
                  </div>
                  <div class="mid-content">
                    <span>Commercial Development</span>
                  </div>
                </div>
                <div class="award-item" data-img="assets/image/gallery/g6.png">
                  <div class="left-content">
                    <h3 class="title">Luxury Residential Apartments</h3>
                  </div>
                  <div class="mid-content">
                    <span>Residential Architecture</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ award-section -->

      <section class="banner-process-area overflow-hidden">
        <div class="service-carousel-wrap">
          <div class="banner-process-carousel">
            <div class="swiper-wrapper antra-swiper-wrapper">
              <div class="swiper-slide elementor-banner-process-item">
                <div class="banner-process-caption">
                  <span class="number">01</span>
                  <h3 class="banner-process-title"><a href="service-details.html">Corporate Campus
                      <br> Design</a></h3>
                  <div class="banner-process-content">
                    A modern business campus planned around efficient workspaces, open landscapes
                    and a strong architectural identity.
                  </div>
                </div>
              </div>
              <div class="swiper-slide elementor-banner-process-item">
                <div class="banner-process-caption">
                  <span class="number">02</span>
                  <h3 class="banner-process-title"><a href="service-details.html">Residential
                      Community <br> Planning</a></h3>
                  <div class="banner-process-content">
                    A thoughtfully planned apartment community with landscaped greens, convenient
                    access and comfortable family living.
                  </div>
                </div>
              </div>
              <div class="swiper-slide elementor-banner-process-item">
                <div class="banner-process-caption">
                  <span class="number">03</span>
                  <h3 class="banner-process-title"><a href="service-details.html">Luxury Apartment
                      <br> Design</a></h3>
                  <div class="banner-process-content">
                    Contemporary residences featuring spacious balconies, refined materials and a
                    welcoming landscaped frontage.
                  </div>
                </div>
              </div>
              <div class="swiper-slide elementor-banner-process-item">
                <div class="banner-process-caption">
                  <span class="number">04</span>
                  <h3 class="banner-process-title"><a href="service-details.html">Premium Residential
                      <br> Community</a></h3>
                  <div class="banner-process-content">
                    A landscaped apartment community with spacious balconies, warm materials and
                    comfortable modern family living.
                  </div>
                </div>
              </div>
            </div>
            <div class="banner-process-image-list">
              <div class="banner-process-img">
                <div class="process-img">
                  <img src="assets/image/about/a6.png" alt="img">
                </div>
              </div>
              <div class="banner-process-img">
                <div class="process-img">
                  <img src="assets/image/gallery/g17.png" alt="img">
                </div>
              </div>
              <div class="banner-process-img">
                <div class="process-img">
                  <img src="assets/image/gallery/g18.png" alt="img">
                </div>
              </div>
              <div class="banner-process-img">
                <div class="process-img">
                  <img src="assets/image/gallery/g6.png" alt="High-rise residential apartment development">
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ banner-process-area -->

      <section class="skill-section pt-130 pb-130 overflow-hidden fade-wrapper">
        <div class="skill-text"></div>
        <div class="shape-1"><img src="assets/img/shapes/skill-shape-1.png" alt="shape"></div>
        <div class="container container-2">
          <div class="row section-heading-wrap pl-0 mw-100 fade-top">
            <div class="shape"><img src="assets/img/shapes/section-heading.png" alt="shape"></div>
            <div class="col-lg-4 col-md-12">
              <div class="section-heading mb-0">
                <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                  data-stagger="0.03">Mission</h4>
              </div>
            </div>
            <div class="col-lg-8 col-md-12">
              <div class="section-heading section-heading-2 mb-0">
                <h2 class="section-title cursor-effect title-2">Our <span>Mission</span></h2>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-5">
              <div class="skill-left-content slide-anim" data-delay="0.3" data-offset="100" data-direction="left">
                <div class="skill-desc">
                  <p>To deliver architecture that is clear in purpose, responsible in its use of resources and
                    distinctive in character, from the first sketch to the completed space.</p>
                </div>
                <div class="skills-items">
                  <div class="skills-item fade-top">
                    <h4 class="title">Interior Design</h4>
                    <div class="progress">
                      <div class="progress-bar wow slideInLeft" data-wow-delay="0ms" data-wow-duration="2000ms"
                        role="progressbar"
                        style="width: 85%; visibility: visible; animation-duration: 2000ms; animation-delay: 0ms; animation-name: slideInLeft;">
                        <span>85%</span>
                        <div class="dot"></div>
                      </div>
                    </div>
                  </div>
                  <div class="skills-item fade-top">
                    <h4 class="title">3D Modeling</h4>
                    <div class="progress">
                      <div class="progress-bar wow slideInLeft" data-wow-delay="0ms" data-wow-duration="2000ms"
                        role="progressbar"
                        style="width: 95%; visibility: visible; animation-duration: 2000ms; animation-delay: 0ms; animation-name: slideInLeft;">
                        <span>95%</span>
                        <div class="dot"></div>
                      </div>
                    </div>
                  </div>
                  <div class="skills-item fade-top">
                    <h4 class="title">2D Planning</h4>
                    <div class="progress">
                      <div class="progress-bar wow slideInLeft" data-wow-delay="0ms" data-wow-duration="2000ms"
                        role="progressbar"
                        style="width: 65%; visibility: visible; animation-duration: 2000ms; animation-delay: 0ms; animation-name: slideInLeft;">
                        <span>65%</span>
                        <div class="dot"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-7">
              <div class="skill-img slide-anim" data-delay="0.3" data-offset="100" data-direction="right">
                <img src="assets/image/about/a7.png" alt="skill">
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ skill-section -->

      <section class="team-section pt-130 pb-130 tl-bg-color fade-wrapper">
        <div class="container container-2">
          <div class="row section-heading-wrap fade-top">
            <div class="shape"><img src="assets/img/shapes/section-heading.png" alt="shape"></div>
            <div class="col-lg-4 col-md-12">
              <div class="section-heading mb-0">
                <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                  data-stagger="0.03">amazing design team</h4>
              </div>
            </div>
            <div class="col-lg-8 col-md-12">
              <div class="section-heading section-heading-2 mb-0">
                <h2 class="section-title  title-2">Meet the <span>Experts Our <br> interior</span>
                  designers</h2>
              </div>
            </div>
          </div>
          <div class="row gy-lg-0 gy-4 fade-wrapper">
            <div class="col-lg-4 col-md-6 fade-top">
              <div class="team-item-2">
                <div class="team-thumb">
                  <img src="assets/image/about/a8.png" alt="team">
                </div>
                <div class="team-content">
                  <h3 class="title"><a href="team-details.html">Mark Jackson</a></h3>
                  <span>Exhibition designer</span>
                  <ul class="team-social">
                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-behance"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-top">
              <div class="team-item-2 item-1">
                <div class="team-thumb">
                  <img src="assets/image/about/a9.png" alt="team">
                </div>
                <div class="team-content">
                  <h3 class="title"><a href="team-details.html">Helen Reeves</a></h3>
                  <span>Production designer</span>
                  <ul class="team-social">
                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-behance"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-top">
              <div class="team-item-2">
                <div class="team-thumb">
                  <img src="assets/image/about/a10.png" alt="team">
                </div>
                <div class="team-content">
                  <h3 class="title"><a href="team-details.html">Alex Podzemsky</a></h3>
                  <span>Graphics Designer</span>
                  <ul class="team-social">
                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-behance"></i></a></li>
                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ team-section -->

      <section class="testimonial-section-2 pt-130 pb-130">
        <div class="bg-shape"><img src="assets/img/shapes/testi-shape-1.png" alt="shape"></div>
        <div class="container container-2">
          <div class="testi-carousel-wrap">
            <div class="testi-carousel testi-carousel-2 overflow-hidden">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <div class="testi-item-2 text-center">
                    <div class="icon"><img src="assets/img/icon/quote.png" alt="icon"></div>
                    <div class="content">
                      <p>&ldquo;PSA translated our requirements into a home that feels open, calm and practical. The
                        planning, natural light and material choices work beautifully together.&rdquo;</p>
                      <div class="testi-author">
                        <div class="author-img">
                          <img src="assets/image/about/a11.png" alt="testi">
                        </div>
                        <div class="author-content">
                          <h4 class="name">Residential Client</h4>
                          <span>Private Residence</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="testi-item-2 text-center">
                    <div class="icon"><img src="assets/img/icon/quote.png" alt="quote"></div>
                    <div class="content">
                      <p>&ldquo;The team balanced design identity with efficient commercial planning. Every stage was
                        clearly communicated and thoughtfully coordinated.&rdquo;</p>
                      <div class="testi-author">
                        <div class="author-img"><img src="assets/image/pro/p4.png" alt="PSA commercial project"></div>
                        <div class="author-content">
                          <h4 class="name">Commercial Client</h4>
                          <span>Workplace Development</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="testi-item-2 text-center">
                    <div class="icon"><img src="assets/img/icon/quote.png" alt="quote"></div>
                    <div class="content">
                      <p>&ldquo;From concept to final visualisation, PSA brought clarity, creativity and a strong
                        understanding of how people would use the space.&rdquo;</p>
                      <div class="testi-author">
                        <div class="author-img"><img src="assets/image/pro/p2.png" alt="PSA institutional project">
                        </div>
                        <div class="author-content">
                          <h4 class="name">Project Partner</h4>
                          <span>Institutional Development</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ testimonial-section -->

      <section class="request-section pb-130">
        <div class="bg-img" data-background="assets/image/about/a12.png"></div>
        <div class="container container-2">
          <div class="row request-wrap">
            <div class="col-lg-6">
              <div class="request-content slide-anim" data-delay="0.3" data-offset="100" data-direction="left">
                <div class="section-heading white-content">
                  <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
                    data-stagger="0.03">get in touch</h4>
                  <h2 class="section-title cursor-effect title-2">Have a <span>Project in <br>
                      Mind?</span> Let’s Make It <br> Happen</h2>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="request-form-wrap slide-anim" data-delay="0.3" data-offset="100" data-direction="right">
                <form action="" method="post" id="ajax_contact" class="form-horizontal">
                  <div class="form-group row">
                    <div class="col-md-6">
                      <div class="form-item">
                        <h4 class="form-title">Full Name *</h4>
                        <input type="text" id="fullname" name="fullname" class="form-control"
                          placeholder="Enter your name">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-item">
                        <h4 class="form-title">phone *</h4>
                        <input type="text" id="phone" name="phone" class="form-control"
                          placeholder="Enter phone number">
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-6">
                      <div class="form-item">
                        <h4 class="form-title">Email Address *</h4>
                        <input type="text" id="email" name="email" class="form-control" placeholder="you@example.com">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-item">
                        <h4 class="form-title">Services *</h4>
                        <input type="text" id="service" name="service" class="form-control"
                          placeholder="Architecture, interiors or planning">
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-md-12">
                      <div class="form-item message-item">
                        <h4 class="form-title">Write Message *</h4>
                        <textarea id="message" name="message" cols="30" rows="5" class="form-control address"
                          placeholder="Your message.."></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="submit-btn">
                    <button id="submit" class="tl-primary-btn white-btn" type="submit">Send Message
                      <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ./ request-section -->

      <?php include('inc/footer.php') ?>
    </div>
  </div>

  <div id="scroll-percentage"><span id="scroll-percentage-value"></span></div>
  <!--scrollup-->

  <!-- JS here -->
  <script src="assets/js/vendor/jquary-3.7.1.min.js"></script>
  <script src="assets/js/vendor/bootstrap-bundle.js"></script>
  <script src="assets/js/vendor/imagesloaded-pkgd.js"></script>
  <script src="assets/js/vendor/waypoints.min.js"></script>
  <script src="assets/js/vendor/venobox.min.js"></script>
  <script src="assets/js/vendor/odometer.min.js"></script>
  <script src="assets/js/vendor/meanmenu.js"></script>
  <script src="assets/js/vendor/jquery.isotope.js"></script>
  <script src="assets/js/vendor/swiper.min.js"></script>
  <script src="assets/js/vendor/split-type.min.js"></script>
  <script src="assets/js/vendor/gsap.min.js"></script>
  <script src="assets/js/vendor/scroll-trigger.min.js"></script>
  <script src="assets/js/vendor/scroll-smoother.js"></script>
  <script src="assets/js/vendor/jquery.carouselTicker.js"></script>
  <script src="assets/js/vendor/nice-select.js"></script>
  <script src="assets/js/vendor/three.min.js"></script>
  <script src="assets/js/vendor/panolens.min.js"></script>
  <script src="assets/js/vendor/jquery.event.move.min.js"></script>
  <script src="assets/js/vendor/jquery.twentytwenty.min.js"></script>
  <script src="assets/js/slider.js"></script>
  <script src="assets/js/banner-process.js"></script>
  <script src="assets/js/contact.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var testimonialElement = document.querySelector(".testi-carousel-2");

      if (testimonialElement && !testimonialElement.swiper) {
        new Swiper(testimonialElement, {
          slidesPerView: 1,
          spaceBetween: 24,
          loop: true,
          speed: 800,
          grabCursor: true,
          autoplay: {
            delay: 4500,
            disableOnInteraction: false
          }
        });
      }
    });
  </script>
</body>

</html>