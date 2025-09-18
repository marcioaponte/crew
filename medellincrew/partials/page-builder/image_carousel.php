<?php
$images = get_sub_field('ic_images');

if (!empty($images)) :
?>
  <section class="c-icarousel">
    <div class="c-icarousel__wrapper">
      <div class="swiper swiper-js-images" id="js-swiper">
        <div class="swiper-wrapper">
          <?php foreach ($images as $img) : ?>
            <div class="swiper-slide">
              <img class="c-icarousel__img" src="<?php echo $img['url']; ?>" alt="<?php echo $img['alt']; ?>">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>