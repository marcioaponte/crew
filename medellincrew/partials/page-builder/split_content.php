<?php
$swap    = get_sub_field('sc_swap');
$content = get_sub_field('sc_content');
$image   = get_sub_field('sc_image');

$class = $swap ? 'c-sc__wrapper--reverse' : '';
?>
<div class="c-sc">
  <div class="o-container">
    <div class="c-sc__wrapper <?php echo $class; ?>">
      <div class="c-sc__column">
        <div class="c-wysiwyg">
          <?php echo $content; ?>
        </div>
      </div>
      <div class="c-sc__column">
        <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" class="c-sc__img">
      </div>
    </div>
  </div>
</div>