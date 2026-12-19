<?php get_header(); ?>

<main>

    <div class="first-view js-first-view course-view is-visible">
        <div class="first-view__inner view course-view__inner">
            <picture>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/premium-meet.webp")); ?>" />
            <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/premium-meet.webp")); ?>" alt="" />
          </picture>
        </div>

        <div class="view__title diving-title course-title">
            <h1 class="course-title__main">コース紹介</h1>
        </div>

        <?php breadcrumbs(); ?>
    </div>
   <!-- パンくずリスト -->
<?php
$course_taxonomies = [
    'sweets'  => 'スイーツコース',
    'koria'   => '韓国グルメ',
    'premium' => 'プレミアムコース',
];
?>
    <!-- もう一つのhtml -->
    <section class="course-detail">
    <div class="course-detail__inner">
      <p class="course-detail__lead">気分や好みに合わせて選べる、3つの食べ放題コースをご用意しています。</p>

      <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
<a href="<?php the_permalink(); ?>"
   id="post-<?php the_ID(); ?>"
   <?php post_class('course-detail__article'); ?>>
   <?php
$course_price = '';
$course_body_blocks = [];

foreach (parse_blocks(get_the_content()) as $block) {
    $classes = preg_split('/\s+/', trim($block['attrs']['className'] ?? ''));

    // 価格の段落を1つだけ取り出し、それ以外は本文に残す
    if (
        $course_price === ''
        && $block['blockName'] === 'core/paragraph'
        && in_array('course__txt-content', $classes, true)
    ) {
        $course_price = render_block($block);
        continue;
    }

    $course_body_blocks[] = $block;
}
?>

<?php if (has_post_thumbnail()) : ?>
  <div class="course-detail__image">
    <?php the_post_thumbnail('full', ['class' => 'course-detail__img']); ?>
  </div>
<?php endif; ?>

<div class="course-detail__body">
  <p class="course-detail__number">COURSE <?php echo esc_html(sprintf('%02d', $wp_query->current_post + 1)); ?></p>

  <div class="course-detail__titles">
    <h2 class="course-detail__title"><?php the_title(); ?></h2>
    <?php echo $course_price; ?>
  </div>

  <div class="course-detail__content">
    <?php echo apply_filters('the_content', serialize_blocks($course_body_blocks)); ?>
  </div>
</div>
</a>

        <?php endwhile; ?>
      <?php endif; ?>

    </div>
  </section>
  <!-- questions呼び出し -->
<?php get_template_part('template-parts/questions'); ?>

</main>

<?php get_footer(); ?>
