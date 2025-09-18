<?php
$tophat   = get_sub_field('serv_tophat');
$title    = get_sub_field('serv_title');
$services = get_sub_field('serv_cards');
?>
<section class="c-serv">
  <div class="o-container">
    <div class="c-serv__wrapper">
      <?php if (!empty($tophat)) : ?>
        <div class="c-serv__tophat">
          <?php echo $tophat; ?>
        </div>
      <?php endif;
      if (!empty($title)) : ?>
        <div class="c-serv__title">
          <?php echo $title; ?>
        </div>
      <?php endif;
      if (!empty($services)) :
        $itemCount = count($services); ?>
        <div class="c-serv__cards c-serv__cards--<?php echo $itemCount; ?>">
          <?php foreach ($services as $item) :
            $img  = $item['image'];
            $link = $item['link'];
          ?>
            <a href="<?php echo $link['url']; ?>" class="c-serv__item">
              <img src="<?php echo $img['sizes']['medium']; ?>" alt="<?php echo $img['alt']; ?>">
              <span class="c-serv__link"><?php echo $link['title']; ?><img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/link_arrow.png" alt="<?php echo $link['title']; ?>"></span>
            </a>
          <?php $itemCount++;
          endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>