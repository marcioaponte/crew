</main>
<footer>
  <section class="c-footer">
    <div class="o-container">
      <div class="o-grid">

        <div class="o-grid__col u-3/12">
          <a href="<?php bloginfo('wpurl'); ?>" alt="<?php bloginfo('name'); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/src/img/logo-footer.webp" alt="" class="c-footer__logo">
          </a>
          <div class="c-footer__text">
            <p>El Poblado</p>
            <p>Medellín, Colombia</p>
            <p><a href="tel:+573014691751">+57 (301) 469-1751</a></p>
          </div>
        </div>

        <div class="o-grid__col u-3/12">
          <div class="c-footer__wrapper">
            <h3 class="c-footer__title">Navigate</h3>
            <?php wp_nav_menu(
              array(
                'theme_location'  => 'navigate-menu',
                'menu_class'      => 'c-footer__menu-wrapper',
                'menu_id'         => 'footer-menu-js',
                'container'       => 'nav',
                'container_class' => 'c-footer__menu'
              )
            ); ?>
          </div>
        </div>

        <div class="o-grid__col u-3/12">
          <div class="c-footer__wrapper">
            <h3 class="c-footer__title">Services</h3>
            <?php wp_nav_menu(
              array(
                'theme_location'  => 'services-menu',
                'menu_class'      => 'c-footer__menu-wrapper',
                'menu_id'         => 'footer-menu-js',
                'container'       => 'nav',
                'container_class' => 'c-footer__menu'
              )
            ); ?>
          </div>
        </div>

        <div class="o-grid__col u-3/12">
          <div class="c-footer__wrapper">

            <h3 class="c-footer__title">Stay connected</h3>
            <nav class="c-footer__social">
              <ul>
                <li>
                  <a href="#">
                    <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/facebook.png" alt="Facebook">
                    <span>Facebook</span>
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/instagram.png" alt="Instagram">
                    <span>Instagram</span>
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/twitter.png" alt="Twitter">
                    <span>Twitter</span>
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/youtube.png" alt="Youtube">
                    <span>Youtube</span>
                  </a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>

    </div>
  </section>
</footer>
<?php wp_footer(); ?>
</body>

</html>