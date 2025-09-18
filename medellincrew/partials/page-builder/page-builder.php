<?php
if (have_rows('page_builder')):
  while (have_rows('page_builder')) :
    the_row();
    $layout = get_row_layout();
    get_theme_component($layout);
  endwhile;
endif;
