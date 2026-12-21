<?php
$portfolioCategories = [
  'residential' => ['title' => 'Residential', 'images' => ['pro/p1.png', 'pro/p8.png', 'pro/p10.png', 'pro/p12.png', 'gallery/g18.png']],
  'commercial' => ['title' => 'Commercial', 'images' => ['pro/p3.png', 'pro/p4.png', 'pro/p5.png', 'pro/p13.png', 'pro/p17.png']],
  'institutional' => ['title' => 'Institutional', 'images' => ['pro/p2.png', 'gallery/g9.png', 'about/a6.png', 'about/a9.png', 'about/a12.png']],
  'perspectives' => ['title' => 'Architectural Perspectives', 'images' => ['about/a13.png', 'about/a4.png', 'about/a8.png', 'about/a10.png', 'about/a15.png']],
];
?>
<section class="portfolio-gallery gallery-inner bg-white" aria-labelledby="portfolio-gallery-title">
  <div class="container container-2">
    <div class="section-heading text-center align-items-center">
      <h4 class="sub-heading">Our Portfolio</h4>
      <h2 class="section-title title-2" id="portfolio-gallery-title">Projects by <span>Category</span></h2>
    </div>
    <div class="portfolio-category-headings" role="group" aria-label="Choose a project category">
      <button type="button" class="portfolio-category-button" data-category="all" aria-expanded="true"
        aria-controls="portfolio-panel-residential portfolio-panel-commercial portfolio-panel-institutional portfolio-panel-perspectives">All</button>
      <?php foreach ($portfolioCategories as $key => $category): ?>
        <button type="button" class="portfolio-category-button" id="portfolio-title-<?php echo $key; ?>"
          aria-controls="portfolio-panel-<?php echo $key; ?>"
          aria-expanded="false"><?php echo $category['title']; ?></button>
      <?php endforeach; ?>
    </div>
    <?php foreach ($portfolioCategories as $key => $category): ?>
      <section class="portfolio-category" id="portfolio-panel-<?php echo $key; ?>"
        aria-labelledby="portfolio-title-<?php echo $key; ?>">
        <h3 class="portfolio-panel-title"><?php echo $category['title']; ?></h3>
        <div class="row gallary-inner-top gy-4">
          <div class="col-lg-6 col-md-6">
            <div class="gallary-inner-item-2 portfolio-category-image">
              <a href="assets/image/<?php echo $category['images'][0]; ?>" class="venobox"
                data-gall="portfolio-<?php echo $key; ?>" aria-label="View <?php echo $category['title']; ?> image 1">
                <img src="assets/image/<?php echo $category['images'][0]; ?>"
                  alt="<?php echo $category['title']; ?> architectural perspective 1" loading="lazy" decoding="async">
              </a>
            </div>
          </div>
          <div class="col-lg-6 col-md-6">
            <div class="gallary-inner-items">
              <?php foreach (array_slice($category['images'], 1) as $index => $file): ?>
                <div class="gallary-inner-item-2 portfolio-category-image">
                  <a href="assets/image/<?php echo $file; ?>" class="venobox" data-gall="portfolio-<?php echo $key; ?>"
                    aria-label="View <?php echo $category['title']; ?> image <?php echo $index + 2; ?>">
                    <img src="assets/image/<?php echo $file; ?>"
                      alt="<?php echo $category['title']; ?> architectural perspective <?php echo $index + 2; ?>"
                      loading="lazy" decoding="async">
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</section>