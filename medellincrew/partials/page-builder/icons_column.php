<?php
$enable = get_sub_field('is_enable');
$title  = get_sub_field('is_title');
$icon   = get_sub_field('is_icon');
$text   = get_sub_field('is_footer_text');
?>
<section class="c-ishow">
  <div class="o-container">
    <div class="c-ishow__wrapper">
      <div class="c-ishow__title"><?php echo $title; ?></div>
      <div class="c-ishow__icons">
        <?php if (!empty($enable)) : ?>
          <div class="c-ishow__line"></div>
        <?php endif;
        foreach ($icon as $val) :
          $iconImage = $val['image'];
          $iconTitle = $val['title'];
          $iconDescription = $val['description'];
        ?>
          <div class="c-ishow__item">
            <div class="c-ishow__icon">
              <img src="<?php echo $iconImage['url']; ?>" alt="<?php echo $iconImage['alt']; ?>">
            </div>
            <div class="c-ishow__text"><?php echo $iconTitle; ?></div>
            <div class="c-ishow__desc"><?php echo $iconDescription; ?></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="c-ishow__footer">
        <?php echo $text; ?>
      </div>
    </div>
  </div>
</section>