<?php
$heading = get_sub_field('tl_title');

// WP_Query arguments
$args = array(
  'post_type'              => array('tours'),
  'post_status'            => array('publish'),
  'nopaging'               => true,
  'posts_per_page'         => '-1',
);

// The Query
$query = new WP_Query($args);
?>
<section class="c-tlisting">
  <div class="o-container">
    <?php if (!empty($heading)) : ?>
      <div class="c-tlisting__heading">
        <?php echo $heading; ?>
      </div>
    <?php endif;
    if ($query->have_posts()) : ?>
      <div class="c-tlisting__wrapper">
        <?php while ($query->have_posts()) :
          $query->the_post();
          $img     = get_the_post_thumbnail_url();
          $title   = get_the_title();
          $excerpt = get_the_excerpt();
          $link    = get_the_permalink(); ?>
          
          <div class="c-tlisting__item">
            <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>" class="c-tlisting__img">
            <div class="c-tlisting__data">
              <div class="c-tlisting__title">
                <?php echo $title; ?>
              </div>
              <div class="c-tlisting__text">
                <?php echo $excerpt; ?>
              </div>
              <a href="<?php echo $link; ?>" class="c-btn c-btn--secondary">
                <span>See details</span>
              </a>
            </div>
          </div>
          
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php wp_reset_postdata(); ?>
