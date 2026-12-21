<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description"
    content="Pradeep Sharma Associates Pvt. Ltd. (PSAPL): integrated real estate development and architectural consultancy in Delhi NCR and North India. 36 years of professional experience.">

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
    .slider-section .banner-summary,
    .slider-section .bottom-content,
    .counter-section .counter-item p,
    .award-section .award-item .number {
      display: none !important;
    }

    .slider-section .hero-copy {
      visibility: hidden;
      pointer-events: none;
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
    .slider-section .section-title .banner-line,
    .slider-section .section-title .banner-line-accent { white-space: normal; }
    .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title { font-size: clamp(28px, 3.8vw, 58px); }
    .slider-section .banner-summary { max-width: 900px; font-size: 16px; line-height: 1.6; }
    .banner-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; margin-top: 24px; }
    .home-reason-title { font-size: 24px; margin-bottom: 14px; }
    .about-section-2 p { margin-bottom: 16px; }
    @media(max-width:767px) {
      .slider-section .banner-summary { font-size: 14px; line-height: 1.5; }
      .banner-actions { gap: 10px; margin-top: 16px; }
    }
    .about-section-2 .about-counter-wrap { align-items: start; }
    .about-section-2 .home-intro-center { margin-top: -45px; min-width: 0; }
    .about-section-2 .home-intro-center .about-desc { margin-top: 22px; }
    .about-section-2 .home-intro-center .about-btn { margin-top: 24px; }
    @media(max-width: 992px) {
      .about-section-2 .home-intro-center { margin-top: 0; }
    }
    @media(min-width: 993px) {
      .home-intro-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 350px) minmax(0, 1fr); gap: 28px; }
      .home-intro-grid > .col-lg-8 { grid-column: 1 / 3; width: auto; padding: 0; }
      .home-intro-grid > .col-lg-4 { grid-column: 3; width: auto; padding: 0; }
      .home-intro-grid .about-counter-wrap { grid-template-columns: minmax(0, 1fr) 350px; gap: 28px; max-width: none; }
      .home-intro-description { grid-column: 2 / 4; padding: 0; }
    }
    .home-intro-description { margin-top: 24px; }
    .about-section-2 { padding-top: 70px; padding-bottom: 70px; }
    .home-intro-grid .about-content-left .about-counter-wrap { margin-top: 65px; }
    .home-intro-grid .about-content-left .about-counter-wrap .counter-img { height: 320px; }
    .home-intro-grid .about-content-right .about-img-1 img { width: 100%; height: 420px; object-fit: cover; border-radius: 24px; }
    .home-intro-grid .home-intro-description { margin-top: 0; }
    .home-intro-description p { margin-bottom: 10px; }
    @media(max-width: 992px) {
      .about-section-2 { padding-top: 45px; padding-bottom: 45px; }
      .home-intro-grid .about-content-left .about-counter-wrap { margin-top: 24px; }
      .home-intro-grid .about-content-right .about-img-1 img { height: 320px; }
      .home-intro-grid .home-intro-description { margin-top: 24px; }
    }
    /* Align the image bottoms and keep the introduction directly below. */
    .home-intro-grid .about-content-right .about-img-1 { height: auto; max-width: none; }
    .home-intro-grid .about-content-right .about-img-1 img { display: block; }
    .home-intro-grid .home-intro-center { margin-top: 0; }
    .home-intro-grid .about-content-left .about-counter-wrap { align-items: end; }
    @media(min-width: 993px) {
      .home-intro-grid { align-items: end; row-gap: 14px; }
      .home-intro-grid > .col-lg-4 { align-self: end; }
      .home-intro-grid .home-intro-description { margin-top: 0; }
    }
    .service-section-2 .service-item-2 .service-content { text-align: center; padding-right: 0; }
    .service-section-2 .service-item-2 .service-thumb { height: 290px; }
    .service-section-2 .service-carousel .swiper-wrapper > div:nth-child(2n+1) .service-item-2 .service-thumb { height: 380px; }
    .service-section-2 .mt-40.text-center { margin-top: 18px; }
    @media(max-width: 767px) {
      .service-section-2 .service-item-2 .service-thumb,
      .service-section-2 .service-carousel .swiper-wrapper > div:nth-child(2n+1) .service-item-2 .service-thumb { height: 280px; }
    }
    .psapl-why { background: #faf9f6; }
    .psapl-why-intro { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-bottom: 40px; }
    .psapl-why-intro .section-title { margin-bottom: 22px; }
    .psapl-why-intro p { max-width: 560px; }
    .psapl-why-photo { position: relative; }
    .psapl-why-photo > img { width: 100%; height: 280px; object-fit: cover; border-radius: 24px; }
    .psapl-experience { position: absolute; bottom: 18px; left: 18px; display: flex; align-items: center; gap: 14px; background: #fff; border-radius: 16px; padding: 14px 20px; box-shadow: 0 8px 25px #00000010; }
    .psapl-experience strong { color: var(--tl-color-theme-primary); font-size: 44px; font-weight: 500; line-height: 1; }
    .psapl-experience span { font-size: 14px; line-height: 1.5; color: var(--tl-color-heading-primary); }
    .psapl-faq { border-top: 1px solid #e3ded4; }
    .psapl-faq-item { border-bottom: 1px solid #e3ded4; transition: background-color .2s ease; }
    .psapl-faq-item summary { display: flex; align-items: center; gap: 20px; padding: 24px 20px; cursor: pointer; list-style: none; font-family: var(--tl-ff-heading); font-size: 22px; line-height: 1.4; color: var(--tl-color-heading-primary); }
    .psapl-faq-item summary::-webkit-details-marker { display: none; }
    .psapl-faq-number { color: var(--tl-color-theme-primary); font-size: 16px; flex-shrink: 0; }
    .psapl-faq-toggle { position: relative; margin-left: auto; width: 32px; height: 32px; border-radius: 50%; background: #efe9de; flex-shrink: 0; }
    .psapl-faq-toggle::before, .psapl-faq-toggle::after { content: ""; position: absolute; background: #51402b; top: 15px; left: 10px; width: 12px; height: 2px; }
    .psapl-faq-toggle::after { transform: rotate(90deg); transition: transform .2s ease; }
    .psapl-faq-item[open] { background: #fff; }
    .psapl-faq-item[open] .psapl-faq-toggle { background: var(--tl-color-theme-primary); }
    .psapl-faq-item[open] .psapl-faq-toggle::after { transform: rotate(0); }
    .psapl-faq-answer { padding: 0 72px 24px 62px; }
    .psapl-faq-answer p { margin: 0; }
    .psapl-faq-item summary:hover { color: var(--tl-color-theme-primary); }
    .psapl-faq-item summary:focus-visible { outline: 2px solid var(--tl-color-theme-primary); outline-offset: -3px; }
    @media(max-width: 991px) { .psapl-why-intro { gap: 30px; } }
    @media(max-width: 767px) {
      .psapl-why { padding: 55px 0; }
      .psapl-why-intro { grid-template-columns: 1fr; }
      .psapl-why-photo > img { height: 250px; }
      .psapl-faq-item summary { font-size: 18px; padding: 20px 12px; gap: 12px; }
      .psapl-faq-answer { padding: 0 20px 22px 44px; }
    }
    @media(prefers-reduced-motion: reduce) { .psapl-faq-item, .psapl-faq-toggle::after { transition: none; } }
    .psapl-why { background: #fff; padding: 80px 0; }
    .psapl-why-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 45px; align-items: stretch; }
    .psapl-why-layout .psapl-why-photo { min-height: 420px; }
    .psapl-why-layout .psapl-why-photo > img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 24px; }
    .psapl-why-layout .psapl-faq { border: 0; }
    .psapl-why-layout .psapl-faq-item { background: #f6f6f6; border: 0; border-radius: 16px; margin-bottom: 12px; overflow: hidden; }
    .psapl-why-layout .psapl-faq-item:last-child { margin-bottom: 0; }
    .psapl-why-layout .psapl-faq-item[open] { background: #faf7f1; border: 0; }
    .psapl-why-layout .psapl-faq-item summary { font-size: 20px; padding: 19px 20px; gap: 14px; }
    .psapl-why-layout .psapl-faq-toggle { background: #fff; }
    .psapl-why-layout .psapl-faq-item[open] .psapl-faq-toggle { background: var(--tl-color-theme-primary); }
    .psapl-why-layout .psapl-faq-answer { padding: 0 24px 22px 55px; }
    @media(max-width: 991px) {
      .psapl-why-layout { grid-template-columns: 1fr; gap: 28px; }
      .psapl-why-layout .psapl-why-photo { min-height: 300px; }
    }
    @media(max-width: 767px) {
      .psapl-why { padding: 50px 0; }
      .psapl-why-layout .psapl-faq-item summary { font-size: 18px; padding: 17px 14px; gap: 10px; }
      .psapl-why-layout .psapl-faq-answer { padding: 0 18px 20px 44px; }
    }
    .psapl-why-layout .psapl-faq-item[open] summary { padding-bottom: 6px; }
    .psapl-why-layout .psapl-faq-answer p { margin-top: 0; }
    .home-stats { padding-top: 30px; }
    .home-stats .counter-item .title { border-bottom: 0; padding-bottom: 0; margin-bottom: 16px; }
    .home-stats .counter-item { text-align: center; }
    .home-stats .counter-item .title { justify-content: center; }
    .slider-section .slider-content-wrap .section-heading .sub-heading { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.3); backdrop-filter: blur(6px); }
    .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title { font-size: clamp(30px, 3.6vw, 58px); line-height: 1.12; letter-spacing: -1.5px; max-width: 1120px; margin: 18px auto 0; text-shadow: 0 2px 24px #0002; }
    .hero-copy { max-width: 900px; margin: 26px auto 0; }
    .hero-disciplines { display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
    .hero-disciplines span { color: #f2e3ca; font-size: 13px; line-height: 1.5; padding: 6px 14px; background: rgba(0,0,0,.18); border: 1px solid rgba(255,255,255,.2); border-radius: 30px; }
    .hero-copy .hero-lead { color: #fff; font-size: 18px; line-height: 1.65; margin: 0 auto 12px; max-width: 850px; }
    .hero-copy .hero-detail { color: rgba(255,255,255,.77); font-size: 15px; line-height: 1.7; max-width: 820px; margin: 0 auto; }
    .hero-experience { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 7px; margin-top: 22px; color: #eee; font-size: 14px; }
    .hero-experience strong { color: #e1bd7d; font-weight: 500; }
    .hero-experience-mark { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; margin-right: 3px; color: #e1bd7d; border-radius: 50%; background: rgba(202,159,86,.14); }
    .slider-section .banner-actions { margin-top: 26px; gap: 14px; }
    .slider-section .banner-actions .tl-primary-btn:first-child { background: var(--tl-color-theme-primary); border-color: var(--tl-color-theme-primary); color: #fff; }
    .slider-section .banner-actions .tl-primary-btn:first-child .icon { background: #fff; color: #9d7537; }
    .slider-section .banner-actions .tl-primary-btn:last-child { border-color: #ffffff70; background: #ffffff08; }
    @media(max-width: 767px) {
      .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title { letter-spacing: -.5px; }
      .hero-copy { margin-top: 18px; }
      .hero-disciplines { gap: 6px; margin-bottom: 14px; }
      .hero-disciplines span { font-size: 11px; padding: 4px 9px; }
      .hero-copy .hero-lead { font-size: 15px; }
      .hero-copy .hero-detail { font-size: 13px; line-height: 1.6; }
      .hero-experience { margin-top: 16px; font-size: 12px; }
      .slider-section .banner-actions { margin-top: 20px; }
    }
    .slider-section .slider-2 .slider-item { padding-bottom: 0; }
    .slider-section .slider-2 .slider-item .slider-content-wrap { padding: 155px 0 55px; }
    .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading { margin-bottom: 0; }
    .slider-section .slider-2 .slider-item .slider-content-wrap .section-heading .section-title { margin-top: 12px; }
    .slider-section .hero-copy { margin-top: 16px; }
    .slider-section .hero-disciplines { margin-bottom: 12px; }
    .slider-section .hero-copy .hero-lead { margin-bottom: 8px; }
    .slider-section .hero-experience { margin-top: 12px; }
    .slider-section .banner-actions { margin-top: 16px; }
    @media(max-width: 767px) {
      .slider-section .slider-2 .slider-item .slider-content-wrap { padding: 130px 0 45px; }
      .slider-section .hero-copy { margin-top: 12px; }
    }
    .project-section-2[hidden] { display: none !important; }
    .service-section-2 .service-item-2 .service-thumb { background: #f0f0ed; }
    .service-section-2 .service-item-2 .service-thumb img { object-fit: contain; }
    .service-section-2 .service-item-2:hover .service-thumb img { transform: none; }
    .service-section-2 .service-item-2 .service-thumb img {
      border-radius: 24px;
      clip-path: inset(0 round 24px);
    }
    .service-section-2 .service-item-2 .service-thumb { display: flex; align-items: center; justify-content: center; background: transparent; }
    .service-section-2 .service-item-2 .service-thumb img { width: auto; height: auto; max-width: 100%; max-height: 100%; }
    .service-section-2 .service-item-2 .service-thumb,
    .service-section-2 .service-carousel .swiper-wrapper > div:nth-child(2n+1) .service-item-2 .service-thumb {
      height: auto;
      margin-bottom: 12px;
    }
    .service-section-2 .service-item-2 .service-thumb img {
      display: block;
      width: 100%;
      height: auto;
      max-height: none;
    }
    .service-section-2 .service-item-2 .service-content .title { margin-bottom: 0; }
    .service-section-2 .service-carousel .swiper-wrapper { align-items: flex-start; }
    .service-section-2 .service-carousel .swiper-slide:nth-child(even) .service-item-2 { padding-top: 70px; }
    .service-section-2 .service-item-2 .service-thumb .number {
      top: 16px;
      left: 18px;
      font-size: 24px;
      color: #fff;
      text-shadow: 0 2px 8px rgba(0,0,0,.65);
      z-index: 1;
    }
    @media(max-width: 767px) {
      .service-section-2 .service-carousel .swiper-slide:nth-child(even) .service-item-2 { padding-top: 0; }
    }
    .home-intro-grid .home-intro-description { grid-column: 1 / -1; width: 100%; max-width: none; padding-left: 0; padding-right: 0; }
    .home-intro-grid .home-intro-description { margin-top: 20px; }
  </style>
  <link rel="stylesheet" href="assets/css/home-responsive.css?v=<?php echo filemtime(__DIR__ . '/assets/css/home-responsive.css'); ?>">
</head>

<body class="home-page">

  <?php include("inc/header.php"); ?>

  <div id="antra-smooth-wrapper">
    <div id="antra-smooth-content">

      <section class="slider-section overflow-hidden">
        <div class="antra-slider slider-2 swiper-container">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="slider-item">
                <div class="bg-img" data-background="assets/image/pro/p6.png"></div>
                <div class="slider-text"><span>Architecture</span></div>
                <div class="container slider-container">
                  <div class="slider-content-wrap">
                    <div class="slider-content">
                      <div class="section-heading white-content text-center align-items-center">
                        <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms"
                          data-duration="1400ms">PRADEEP SHARMA ASSOCIATES</h4>
                        <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms"
                          data-duration="1400ms"><span class="banner-line">WHERE LAND POTENTIAL</span><br><span class="banner-line-accent">MEETS DEVELOPMENT EXPERTISE</span></h2>
                        <div class="hero-copy" data-animation="antra-fadeInUp" data-delay="1300ms" data-duration="1400ms">
                          <div class="hero-disciplines"><span>Real Estate Development</span><span>Architecture</span><span>Strategic Advisory</span></div>
                          <p class="hero-lead">We integrate real estate intelligence, development strategy, master planning and architectural expertise to transform opportunities into successful developments.</p>
                          <p class="hero-detail">From land acquisition advisory and feasibility assessment to project conceptualisation, statutory approvals and development management, PSAPL offers an integrated approach to real estate development.</p>
                          <div class="hero-experience"><span class="hero-experience-mark" aria-hidden="true"><i class="fa-solid fa-award"></i></span><strong>36 Years</strong><span>of Professional Experience</span></div>
                        </div><div class="banner-actions"><a href="service.php" class="tl-primary-btn white-btn">Explore Our Expertise <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a> <a href="contact.php" class="tl-primary-btn white-btn">Discuss Your Project <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="slider-item">
                <div class="bg-img" data-background="assets/image/gallery/g17.png"></div>
                <div class="slider-text"><span>Interior</span></div>
                <div class="container slider-container">
                  <div class="slider-content-wrap">
                    <div class="slider-content">
                      <div class="section-heading white-content text-center align-items-center">
                        <h4 class="sub-heading" data-animation="antra-fadeInDown" data-delay="1000ms"
                          data-duration="1400ms">PRADEEP SHARMA ASSOCIATES</h4>
                        <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms"
                          data-duration="1400ms"><span class="banner-line">WHERE LAND POTENTIAL</span><br><span class="banner-line-accent">MEETS DEVELOPMENT EXPERTISE</span></h2>
                        <div class="hero-copy" data-animation="antra-fadeInUp" data-delay="1300ms" data-duration="1400ms">
                          <div class="hero-disciplines"><span>Real Estate Development</span><span>Architecture</span><span>Strategic Advisory</span></div>
                          <p class="hero-lead">We integrate real estate intelligence, development strategy, master planning and architectural expertise to transform opportunities into successful developments.</p>
                          <p class="hero-detail">From land acquisition advisory and feasibility assessment to project conceptualisation, statutory approvals and development management, PSAPL offers an integrated approach to real estate development.</p>
                          <div class="hero-experience"><span class="hero-experience-mark" aria-hidden="true"><i class="fa-solid fa-award"></i></span><strong>36 Years</strong><span>of Professional Experience</span></div>
                        </div><div class="banner-actions"><a href="service.php" class="tl-primary-btn white-btn">Explore Our Expertise <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a> <a href="contact.php" class="tl-primary-btn white-btn">Discuss Your Project <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a></div>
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
                          data-duration="1400ms">PRADEEP SHARMA ASSOCIATES</h4>
                        <h2 class="section-title cursor-effect" data-animation="antra-fadeInDown" data-delay="1200ms"
                          data-duration="1400ms"><span class="banner-line">WHERE LAND POTENTIAL</span><br><span class="banner-line-accent">MEETS DEVELOPMENT EXPERTISE</span></h2>
                        <div class="hero-copy" data-animation="antra-fadeInUp" data-delay="1300ms" data-duration="1400ms">
                          <div class="hero-disciplines"><span>Real Estate Development</span><span>Architecture</span><span>Strategic Advisory</span></div>
                          <p class="hero-lead">We integrate real estate intelligence, development strategy, master planning and architectural expertise to transform opportunities into successful developments.</p>
                          <p class="hero-detail">From land acquisition advisory and feasibility assessment to project conceptualisation, statutory approvals and development management, PSAPL offers an integrated approach to real estate development.</p>
                          <div class="hero-experience"><span class="hero-experience-mark" aria-hidden="true"><i class="fa-solid fa-award"></i></span><strong>36 Years</strong><span>of Professional Experience</span></div>
                        </div><div class="banner-actions"><a href="service.php" class="tl-primary-btn white-btn">Explore Our Expertise <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a> <a href="contact.php" class="tl-primary-btn white-btn">Discuss Your Project <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a></div>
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
        <div class="shape-1"><img src="assets/img/shapes/about-shape-1.png" alt=""></div>
        <div class="container container-2">
          <div class="row about-wrap-2 home-intro-grid">
            <div class="col-lg-8">
              <div class="about-content-left slide-anim" data-delay="0.3" data-offset="100" data-direction="left">
                <div class="section-heading">
                  <h4 class="sub-heading">Introduction</h4>
                  <h2 class="section-title cursor-effect title-2">Beyond Architecture. <span>Into Real Estate Development.</span></h2>
                </div>
                <div class="about-counter-wrap">
                  <div class="counter-content"><h3 class="title"><span class="odometer" data-count="36">0</span></h3><p>Years of <br>Professional Experience</p></div>
                  <div class="home-intro-center"><div class="counter-img"><img src="assets/image/about/a13.png" alt="PSAPL architecture"></div></div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="about-content-right slide-anim" data-delay="0.3" data-offset="100" data-direction="right">
                <div class="about-img-1"><img src="assets/image/about/a14.png" alt="PSAPL development"></div>
                
              </div>
            </div>
<div class="about-desc home-intro-description"><p>Successful real estate development requires more than good architecture. It demands a comprehensive understanding of land, markets, regulations, development economics and the built environment.</p>
<p>At Pradeep Sharma Associates Pvt. Ltd. (PSAPL), we bring these disciplines together.</p>
<p>With 36 years of professional experience, we work with developers, landowners, investors and institutional clients to identify opportunities, evaluate development potential, formulate strategies and translate ideas into practical development solutions.</p>
<p>Our approach combines commercial understanding with technical expertise, ensuring that every development is considered from both an investment and design perspective.</p>
                  <div class="about-btn"><a href="about.php" class="tl-primary-btn">More About Us <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a></div>
                </div>
          </div>
        </div>
      </section>
      <section class="service-section-2 bg-grey pt-130 pb-130 overflow-hidden fade-wrapper">
        <div class="container container-2">
          <div class="section-heading text-center align-items-center"><h4 class="sub-heading">Our core capabilities</h4><h2 class="section-title cursor-effect title-2">Explore <span>Our Expertise</span></h2></div>
          <div class="service-carousel swiper fade-top"><div class="swiper-wrapper">
<div class="swiper-slide"><div class="service-item-2"><div class="service-thumb"><img src="assets/image/gallery/g17.png" alt="Residential land development opportunity" loading="lazy"><span class="number">01</span></div><div class="service-content"><h5 class="title"><a href="service.php">Land &amp; Pre-acquisition Advisory</a></h5></div></div></div>
<div class="swiper-slide"><div class="service-item-2"><div class="service-thumb"><img src="assets/image/about/a6.png" alt="Integrated campus development and master planning" loading="lazy"><span class="number">02</span></div><div class="service-content"><h5 class="title"><a href="service.php">Development Planning &amp; Master Planning</a></h5></div></div></div>
<div class="swiper-slide"><div class="service-item-2"><div class="service-thumb"><img src="assets/image/pro/p13.png" alt="Commercial retail development for market and feasibility assessment" loading="lazy"><span class="number">03</span></div><div class="service-content"><h5 class="title"><a href="service.php">Market Research &amp; Feasibility</a></h5></div></div></div>
<div class="swiper-slide"><div class="service-item-2"><div class="service-thumb"><img src="assets/image/about/a11.png" alt="Institutional building project" loading="lazy"><span class="number">04</span></div><div class="service-content"><h5 class="title"><a href="service.php">Statutory Approvals &amp; Regulatory Coordination</a></h5></div></div></div>
<div class="swiper-slide"><div class="service-item-2"><div class="service-thumb"><img src="assets/image/about/a13.png" alt="Contemporary architectural design" loading="lazy"><span class="number">05</span></div><div class="service-content"><h5 class="title"><a href="service.php">Architecture &amp; Design</a></h5></div></div></div>
<div class="swiper-slide"><div class="service-item-2"><div class="service-thumb"><img src="assets/image/gallery/g8.png" alt="Large scale residential development" loading="lazy"><span class="number">06</span></div><div class="service-content"><h5 class="title"><a href="service.php">Development Management &amp; Partnerships</a></h5></div></div></div>

          </div>
          </div><div class="mt-40 text-center"><a href="service.php" class="tl-primary-btn">Explore Our Services <span class="icon"><i class="fa-regular fa-arrow-right"></i></span></a></div>
        </div>
      </section>
      <section class="psapl-why pt-130 pb-130">
        <div class="container container-2">
          <div class="section-heading text-center align-items-center">
            <h4 class="sub-heading">Why PSAPL?</h4>
            <h2 class="section-title title-2">An Integrated <span>Perspective</span></h2>
          </div>
          <div class="psapl-why-layout">
            <div class="psapl-why-photo"><img src="assets/image/about/a5.png" alt="PSAPL integrated development expertise"></div>
            <div class="psapl-faq"><details class="psapl-faq-item" name="psapl-perspective" open><summary><span class="psapl-faq-number">01</span><span>An Integrated Perspective</span><span class="psapl-faq-toggle" aria-hidden="true"></span></summary><div class="psapl-faq-answer"><p>We understand the relationship between land, regulations, market demand, financial viability and architectural design.</p></div></details>
<details class="psapl-faq-item" name="psapl-perspective"><summary><span class="psapl-faq-number">02</span><span>Development-oriented Thinking</span><span class="psapl-faq-toggle" aria-hidden="true"></span></summary><div class="psapl-faq-answer"><p>Our approach begins with the development opportunity and considers the commercial and technical implications at every stage.</p></div></details>
<details class="psapl-faq-item" name="psapl-perspective"><summary><span class="psapl-faq-number">03</span><span>Professional Experience</span><span class="psapl-faq-toggle" aria-hidden="true"></span></summary><div class="psapl-faq-answer"><p>36 years of professional experience across real estate development and architectural consultancy.</p></div></details>
<details class="psapl-faq-item" name="psapl-perspective"><summary><span class="psapl-faq-number">04</span><span>NCR Market Understanding</span><span class="psapl-faq-toggle" aria-hidden="true"></span></summary><div class="psapl-faq-answer"><p>Extensive professional exposure to development processes and real estate markets across the National Capital Region.</p></div></details>
<details class="psapl-faq-item" name="psapl-perspective"><summary><span class="psapl-faq-number">05</span><span>End-to-end Perspective</span><span class="psapl-faq-toggle" aria-hidden="true"></span></summary><div class="psapl-faq-answer"><p>We bring together the different professional disciplines required to take a development opportunity from initial assessment to implementation.</p></div></details>
</div>
          </div>
        </div>
      </section>
      <section class="home-stats counter-section pt-80 pb-80 bg-white">
        <div class="container container-2">
          <div class="row gy-5">
            <div class="col-lg-3 col-md-6"><div class="counter-item"><h3 class="title"><span class="odometer" data-count="36">0</span><span class="icon">+</span></h3><h4 class="sub-title">Years experience</h4></div></div>
            <div class="col-lg-3 col-md-6"><div class="counter-item"><h3 class="title"><span class="odometer" data-count="189">0</span><span class="icon">+</span></h3><h4 class="sub-title">Projects completed</h4></div></div>
            <div class="col-lg-3 col-md-6"><div class="counter-item"><h3 class="title"><span class="odometer" data-count="265">0</span><span class="icon">+</span></h3><h4 class="sub-title">Design Collaborations</h4></div></div>
            <div class="col-lg-3 col-md-6"><div class="counter-item"><h3 class="title"><span class="odometer" data-count="328">0</span><span class="icon">+</span></h3><h4 class="sub-title">Design Commitments</h4></div></div>
          </div>
        </div>
      </section>
      <section class="project-section-2 bg-grey pt-130 overflow-hidden" hidden>
        <div class="shape-1"><img src="assets/img/shapes/project-shape-2.png" alt="shape"></div>
        <div class="container container-2">
          <div class="section-heading text-center align-items-center">
            <h4 class="sub-heading" data-text-animation="fade-in-right" data-split="char" data-duration="0.9"
              data-stagger="0.03">Our Projects</h4>
            <h2 class="section-title cursor-effect title-2">Our <span>Portfolio</span></h2>
            <p>From private residences to commercial and institutional developments, our portfolio reflects a careful
              response to site, function, climate and the people who use each space.</p>
          </div>
          <div class="project-item-wrap-2">
            <div class="project-item-2 antra-hover-view">
              <div class="project-thumb">
                <img src="assets/image/about/a6.png"
                    alt="Modern corporate business campus">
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
              <div class="project-thumb">
                <img src="assets/image/pro/p7.png" alt="project">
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
              <div class="project-thumb">
              <img src="assets/image/pro/p8.png" alt="project">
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
              <div class="project-thumb">
                <img src="assets/image/pro/p9.png" alt="project">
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































