<?php
$variation = get_sub_field('te_variation');
$content   = get_sub_field('te_content');
$class = ($variation == 'narrow' ? 'c-wysiwyg__wrapper--narrow' : ''); 
if (!empty($content)) :
?>
  <section class="c-wysiwyg">
    <div class="o-container">
      <div class="c-wysiwyg__wrapper <?php echo $class; ?>">
        <?php echo $content; ?>
      </div>
    </div>
  </section>
<?php endif; ?>