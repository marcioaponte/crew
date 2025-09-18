<?php
$icon        = get_sub_field('fc_icon');
$title       = get_sub_field('fc_title');
$description = get_sub_field('fc_description');
$card        = get_sub_field('fc_card');
$color       = get_sub_field('fc_color');
?>
<section class="c-fcard">
  <div class="o-container">
    <div class="c-fcard__wrapper">
      <div class="c-fcard__content">
        <?php if (!empty($icon)) : ?>
          <div class="c-fcard__icon">
            <img src="<?php echo $icon['url']; ?>" alt="<?php echo $icon['alt']; ?>">
          </div>
        <?php endif;
        if (!empty($title)) : ?>
          <div class="c-fcard__title">
            <?php echo $title; ?>
          </div>
        <?php endif;
        if (!empty($description)) : ?>
          <div class="c-fcard__desc">
            <?php echo $description; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php if (!empty($card)) :
        $postID = $card[0]->ID;
        $gallery = get_field('image_gallery', $postID);
        $postTitle = get_the_title( $postID );
        $postExcerpt = get_the_excerpt( $postID );
        $btnText = get_post_type($postID) == 'rentals' ? 'See details' : 'I\'m interested';
        $link = get_the_permalink($postID);
      ?>
        <div class="c-fcard__data">
          <?php if (!empty($gallery)) : ?>
            <div class="c-fcard__swiper">

              <div class="swiper js-swiper-card" id="card-swiper">
                <div class="swiper-wrapper">
                  <?php foreach ($gallery as $img) : ?>
                    <div class="swiper-slide">
                      <img src="<?php echo $img['url']; ?>" alt="<?php echo $img['alt']; ?>">
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

            </div>
          <?php endif; ?>
          <div class="c-fcard__info">
            <h3 class="c-fcard__infotitle"><?php echo $postTitle; ?></h3>
            <p class="c-fcard__infodesc"><?php echo $postExcerpt; ?></p>
            <a href="<?php echo $link; ?>" class="c-fcard__cta c-btn c-btn--secondary">
              <span><?php echo $btnText; ?></span>
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="c-fcard__footer"></div>
</section>