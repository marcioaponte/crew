<?php
$poster = get_sub_field('vid_image');
$link   = get_sub_field('vid_url');

$video_id = explode("?v=", $link);
if (empty($video_id[1])) {
  $video_id = explode("/v/", $link);
  $video_id = explode("&", $video_id[1]);
  $video_id = $video_id[0];
} else {
  $video_id = $video_id[1];
}

?>
<section class="c-video">
  <div class="o-container">
    <div class="c-video__wrapper">
      <div class="c-video__poster js-video-poster">
        <img src="<?php echo get_template_directory_uri(); ?>/src/img/icons/play.png" alt="Play testimonial" class="c-video__posterplay js-video-play">

        <img src="<?php echo $poster['url']; ?>" alt="<?php echo $poster['alt']; ?>" class="c-video__posterimg">
      </div>
      <iframe class="c-video__iframe" src="https://www.youtube.com/embed/<?php echo $video_id; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
  </div>
</section>