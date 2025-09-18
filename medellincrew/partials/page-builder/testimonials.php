<?php
$testimonials = get_sub_field('vt_testimonials');
$cta          = get_sub_field('vt_cta');
?>
<section class="c-vt">
  <div class="c-vt__wrapper">
    <?php if (!empty($testimonials)) : ?>
      <div class="o-container">
        <div class="c-vt__testimonials">
          <?php foreach ($testimonials as $item) :
            $poster = $item['poster'];
            $name   = $item['name'];
            $date   = $item['date'];
            $link   = $item['link'];
          ?>
            <a href="<?php echo $link['url']; ?>" class="c-vt__item" target="<?php echo $link['target']; ?>">
              <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/play.png" alt="Play testimonial" class="c-vt__play">
              <img src="<?php echo $poster['sizes']['medium']; ?>" alt="<?php echo $poster['alt']; ?>" class="c-vt__bg">
              <div class="c-vt__info">
                <span class="c-vt__name"><?php echo $name; ?></span>
                <span class="c-vt__date"><?php echo $date; ?></span>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
    <div class="c-vt__footer">
      <?php if (!empty($cta)) {
        get_template_part('partials/components/buttons', null, $cta);
      } ?>
    </div>
  </div>
</section>