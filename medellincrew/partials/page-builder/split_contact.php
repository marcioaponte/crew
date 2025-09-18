<?php
$title   = get_sub_field('sc_title');
$subtext = get_sub_field('sc_subtext');
$cta  = get_sub_field('sc_button');
$form    = get_sub_field('sc_form');
?>
<section class="c-scontact">
  <div class="c-scontact__wrapper">
    <div class="c-scontact__col">
      <div class="c-scontact__content">
        <h2 class="c-scontact__title">
          <?php echo $title; ?>
        </h2>
        <div class="c-scontact__subtext">
          <?php echo $subtext; ?>
        </div>
        <?php get_template_part('partials/components/buttons', null, $cta); ?>
      </div>

    </div>
    <div class="c-scontact__col">
      <div class="c-scontact__form">
        <?php echo do_shortcode('[contact-form-7 id="' . $form[0] . '" title="Contact"]') ?>
      </div>
    </div>
  </div>
</section>