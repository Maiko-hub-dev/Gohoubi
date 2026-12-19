<?php
$slug = get_post_field('post_name', get_queried_object_id());

if ($slug === 'sweets') {
    $image_pc = '/image/webp/choco.webp';
    $image_sp = '/image/webp/choco.webp';

} elseif ($slug === 'premium') {
    $image_pc = '/image/webp/premium-meet.webp';
    $image_sp = '/image/webp/premium-meet.webp';

} elseif ($slug === 'korian') {
    $image_pc = '/image/webp/koria-fv.webp';
    $image_sp = '/image/webp/koria-fv.webp';

} else {
    $image_pc = '/images/common/NoImage.jpg';
    $image_sp = '/images/common/NoImage.jpg';
}
?>

<div class="first-view js-first-view course-view is-visible">
  <div class="first-view__inner view course-view__inner">
    <picture>
      <source
        media="(max-width: 767px)"
        srcset="<?php echo esc_url(get_theme_file_uri($image_sp)); ?>"
      />
      <img
        src="<?php echo esc_url(get_theme_file_uri($image_pc)); ?>"
        alt=""
      />
    </picture>
  </div>
  <div class="view__title diving-title course-title">
    <h1 class="course-title__main"><?php the_title(); ?></h1>
  </div>
  <?php breadcrumbs(); ?>
</div>
