<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?php bloginfo('name'); ?> |
    <?php is_home() ? bloginfo('description') : wp_title(''); ?>
  </title>

  <?php wp_head(); ?>
</head>
<header class="c-header">
  <section class="o-container">
    <div class="c-header__wrapper">
      <a href="<?php bloginfo('wpurl'); ?>" class="c-header__logo">
        <img src="<?php echo get_template_directory_uri(); ?>/src/img/logo-azul.webp" alt="<?php bloginfo('name'); ?>">
      </a>
      <div class="c-resmenu js-hamburger">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
      </div>
      <?php wp_nav_menu(
        array(
          'theme_location'  => 'main-menu',
          'menu_class'      => 'c-menu__wrapper',
          'menu_id'         => 'main-menu-js',
          'container'       => 'nav',
          'container_class' => 'c-menu'
        )
      ); ?>
    </div>
  </section>
</header>

<body>
  <main>