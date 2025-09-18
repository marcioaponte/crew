<?php
$image = get_sub_field('fui_image');

if (!empty($image)) :
?>
  <section class="c-fwimage">
    <img src="<?php echo $image['url'] ?>" alt="<?php echo $image['alt'] ?>" class="c-fwimage__img">
  </section>
<?php endif; ?>