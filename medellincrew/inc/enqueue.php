<?php
/**
 * Enqueue scripts
 */
function acc_enqueue_styles()
{
  /* Third party */
  wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), null, false);
  wp_register_style('aos-css', 'https://unpkg.com/aos@2.3.1/dist/aos.css', false, '2.3.1');
  wp_enqueue_style('aos-css');
  /* Swiper */
  wp_enqueue_script('swiper-js', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.js', array(), null, false);
  wp_register_style('swiper-css','https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.css', false, false);
  wp_enqueue_style('swiper-css');

  /* Project enqueue */
  wp_enqueue_script('scripts', get_stylesheet_directory_uri() . '/dist/app.js', array('aos-js', 'swiper-js'), null, true);
  wp_register_style('styles', get_stylesheet_directory_uri() . '/dist/style.css', false, '1.0.0');
  wp_enqueue_style('styles');
  wp_register_style('base', get_stylesheet_directory_uri() . '/style.css', false, '1.0.0');
  wp_enqueue_style('base');
}
add_action('wp_enqueue_scripts', 'acc_enqueue_styles');
