<?php
$text = get_sub_field('scta_text');
$cta  = get_sub_field('scta_cta');
?>
<section class="c-scta">
  <div class="o-container">
    <div class="c-scta__wrapper">
      <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/flag-blue.png" alt="Medellín Crew" class="c-scta__flag">
      <div class="c-scta__content">
        <?php if (!empty($text)) : ?>
          <div class="c-scta__title">
            <?php echo $text; ?>
          </div>
        <?php endif;
        if (!empty($cta)) {
          get_template_part('partials/components/buttons', null, $cta);
        }
        ?>
      </div>
    </div>
  </div>
</section>