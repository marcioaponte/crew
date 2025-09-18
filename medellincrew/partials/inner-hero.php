<?php
$content = get_field('ih_content');
$image   = get_the_post_thumbnail_url();
?>
<?php if (!empty($image) || !empty($content)) : ?>
  <section class="c-ihero" style="background-image: url('<?php echo $image; ?>');">
    <div class="c-ihero__wrapper">
      <?php if (!empty($content)) : ?>
        <div class="c-ihero__content">
          <?php echo $content; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>