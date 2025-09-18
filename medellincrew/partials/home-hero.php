<?php
$image = get_field('hh_image');
$text  = get_field('hh_text');
$cta   = get_field('hh_button');
?>
<section class="c-hhero">
  <div class="c-hhero__wrapper">
    <?php if (!empty($image)) : ?>
      <div class="c-hhero__bgimage">
        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" />
      </div>
    <?php endif;
    if (!empty($text) || !empty($cta)) : ?>
      <div class="c-hhero__content">
        <?php if (!empty($text)) : ?>
          <div class="c-hhero__text">
            <?php echo $text; ?>
          </div>
        <?php endif;
        if (!empty($cta)) {
          get_template_part('partials/components/buttons', null, $cta);
        }; ?>
      </div>
    <?php endif; ?>
  </div>
</section>