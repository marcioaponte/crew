<?php
$tophat  = get_sub_field('rent_tophat');
$title   = get_sub_field('rent_title');
$rentals = get_sub_field('rentals');
$cta     = get_sub_field('rent_button');
?>
<section class="c-rentals">
  <div class="o-container">
    <div class="c-rentals__top">
      <div class="c-rentals__title">
        <?php if (!empty($tophat)) : ?>
          <div class="c-rentals__tophat"><?php echo $tophat; ?></div>
        <?php endif;
        if (!empty($title)) : ?>
          <h2><?php echo nl2br($title); ?></h2>
        <?php endif; ?>
      </div>
      <?php if (!empty($cta)) : ?>
        <a href="#" class="c-btn c-btn--outline">
          <span>See All Our Rentals</span>
        </a>
      <?php endif; ?>
    </div>


    <div class="c-rentals__carousel">
      <div class="swiper swiper-js-rentals" id="js-swiper-rentals">
        <div class="swiper-wrapper">
          <?php foreach ($rentals as $id) :
            $bedrooms = get_field('rent_bedrooms', $id);
            $soft     = get_field('rent_soft', $id);
            $beds     = get_field('rent_beds', $id);
            $content  = get_the_excerpt($id);
            $image    = get_the_post_thumbnail_url($id);
            $title    = get_the_title($id);
          ?>
            <div class="swiper-slide">

              <div class="c-rentals__card">
                <img src="<?php echo $image; ?>" alt="<?php echo $title; ?>" class="c-rentals__img">
                <div class="c-rentals__content">
                  <h3><?php echo $title; ?></h3>
                  <p><?php echo $content; ?></p>
                  <ul class="c-rentals__details">
                    <li><?php echo $beds; ?> Beds</li>
                    <li><?php echo $bedrooms; ?> Bedrooms</li>
                    <li><?php echo $soft; ?> Soft</li>
                  </ul>
                  <a href="<?php echo get_permalink($id); ?>" class="c-btn c-btn--secondary">
                    <span>See Details</span>
                  </a>
                </div>
              </div>

            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>


  </div>
</section>