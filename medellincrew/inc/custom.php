<?php
/* Add theme support */
add_theme_support( 'post-thumbnails' );

/**
 * Register menu functions
 */
function crew_menu()
{
  register_nav_menus(
    array(
      'main-menu'   => _('Main menu'),
      'navigate-menu' => _('Navigate menu'),
      'services-menu' => _('Services menu')
    )
  );
}
add_action('init', 'crew_menu');

/**
 * Add custom class to nav menu link
 */
function add_menuclass($ulclass)
{
  return preg_replace('/<a /', '<a class="c-menu__link"', $ulclass);
}
add_filter('wp_nav_menu', 'add_menuclass');

// Better Debugging
function printr($var)
{
  echo '<pre>';
  print_r($var);
  echo '</pre>';
}

// Get component part
function get_theme_component($component_slug)
{
  if ($component_slug !== "") {
    get_template_part("partials/page-builder/$component_slug");
  }
}

/* Disable theme editor */
function disable_theme_editor()
{
  define('DISALLOW_FILE_EDIT', TRUE);
}
add_action('admin_init', 'disable_theme_editor');

/**
 * Filter the except length to 20 words.
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */
function wpdocs_custom_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'wpdocs_custom_excerpt_length', 999 );