<?php
$tophat = get_sub_field('wa_tophat');
$title = get_sub_field('wa_title');
$text = get_sub_field('wa_text');
$cta = get_sub_field('wa_button');
?>
<section class="c-wacta">
  <div class="o-container">
    <div class="o-grid">
      <div class="o-grid__col u-12/12">
        <?php if (!empty($tophat)) : ?>
          <div class="c-wacta__tophat">
            <?php echo $tophat; ?>
          </div>
        <?php endif;
        if (!empty($title)) : ?>
          <div class="c-wacta__title">
            <?php echo $title; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="o-grid c-wacta__button">
      <div class="o-grid__col u-6/12 u-12/12@md">
        <?php if (!empty($cta)) {
          get_template_part('partials/components/buttons', null, $cta);
        }; ?>
      </div>
      <div class="o-grid__col u-6/12 u-12/12@md">
        <?php if (!empty($text)) : ?>
          <div class="c-wysiwyg">
            <?php echo $text; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>