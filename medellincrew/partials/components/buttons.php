<?php
$class = 'c-btn c-btn--' . $args['btn_type'];
$title = $args['btn_link']['title'];
$url = $args['btn_link']['url'];
$target = $args['btn_link']['target'] ?: '_self';
?>

<a class="<?php echo $class; ?>" href="<?php echo $url; ?>" target="<?php echo $target; ?>">
  <?php if ($args['btn_type'] === 'whatsapp') : ?>
    <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/whatsapp.png" alt="Whatsapp" class="c-icon">
  <?php endif; ?>
  <span><?php echo $title; ?></span>
</a>