<?php
$title = get_sub_field('gr_title');
$text  = get_sub_field('gr_text');
$image = get_sub_field('gr_image');
?>
<section class="c-guarant">
  <div class="o-container">
    <div class="c-guarant__wrapper">
      <div class="c-guarant__col3">
        <div class="c-guarant__title">
          <?php echo $title; ?>
        </div>
        <div class="c-guarant__text">
          <?php echo $text; ?>
        </div>
      </div>
      <div class="c-guarant__col1">
        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" class="c-guarant__img">
      </div>
    </div>
  </div>
</section>