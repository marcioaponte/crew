<?php
$tophat   = get_sub_field('pack_tophat');
$title    = get_sub_field('pack_title');
$cards    = get_sub_field('pack_cards');
$reminder = get_sub_field('pack_reminder');
$cta      = get_sub_field('pack_cta');
?>
<section class="c-pack">
  <div class="c-pack__wrapper">
    <div class="o-container">
      <?php if (!empty($tophat)) : ?>
        <div class="c-pack__tophat">
          <?php echo $tophat; ?>
        </div>
      <?php endif;
      if (!empty($title)) : ?>
        <div class="c-pack__title">
          <?php echo nl2br($title); ?>
        </div>
      <?php endif; ?>
    </div>
    <?php if (!empty($cards)) : ?>
      <div class="o-container">
        <div class="c-pack__cards">
          <?php $counter = 0;
          foreach ($cards as $card) :
            $ID      = $card->ID;
            $title   = get_the_title($ID);
            $list    = get_field('services', $ID);
            $class   = $counter == 1 ? ' c-pcard--featured' : '';
          ?>
            <div class="c-pcard<?php echo $class; ?>">
              <div class="c-pcard__title">
                <?php if ($counter == 1) : ?>
                  <div class="c-pcard__flag">
                    <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/flag.png" alt="Medellin crew flag">
                  </div>
                <?php endif; ?>
                <?php echo $title; ?>
              </div>
              <?php if (!empty($list)) : ?>
                <ol class="c-pcard__list">
                  <?php foreach ($list as $item) : ?>
                    <li class="<?php echo $item['included'] ? 'is-active' : 'not-active' ?>">
                      <i class="c-pcard__icon"><img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/check_<?php echo $item['included'] ? 'orange' : 'grey'; ?>.png" alt=""></i>
                      <?php echo $item['service_name']; ?>
                    </li>
                  <?php endforeach; ?>
                </ol>
              <?php endif; ?>
            </div>
          <?php $counter++;
          endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
    <?php if (!empty($reminder) || !empty($cta)) : ?>
      <div class="c-pack__footer">
        <div class="o-container">
          <?php if (!empty($reminder)) : ?>
            <div class="c-pack__reminder"><?php echo $reminder; ?></div>
          <?php endif;
          if (!empty($cta)) {
            get_template_part('partials/components/buttons', null, $cta);
          } ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>