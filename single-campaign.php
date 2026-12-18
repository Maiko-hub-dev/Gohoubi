<?php get_header(); ?>

<main>
  <div class="first-view js-first-view campaign-view is-visible">
    <div class="first-view__inner view campaign-view__inner">
      <picture>
        <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/campain0.webp")); ?>" />
        <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/campain0.webp")); ?>" alt="" />
      </picture>
    </div>
    <div class="view__title diving-title campaign-title">
      <h1 class="campaign-title__main"><?php single_post_title(); ?></h1>
    </div>
    <?php breadcrumbs(); ?>
  </div>
  <!-- パンくずリスト -->
  <section class="campaign-detail">
    <div class="campaign-detail__inner">

      <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>

          <article id="post-<?php the_ID(); ?>" <?php post_class('campaign-detail__article'); ?>>

            <h2 class="campaign-detail__title">
              <?php the_title(); ?>
            </h2>

            <?php if (has_post_thumbnail()) : ?>
              <div class="campaign-detail__image">
                <?php
                the_post_thumbnail('full', [
                  'class' => 'campaign-detail__img',
                ]);
                ?>
              </div>
            <?php endif; ?>

            <div class="campaign-detail__content">
              <?php the_content(); ?>
            </div>

            <div class="campaign-detail__back">
              
              <div class="common__btn-wrap one-back">
                    <a
                      href="<?php echo esc_url(get_post_type_archive_link('campaign')); ?>"
                      class="campaign__btn common__btn one-back"
                    >
                      <span class="campaign__btn--text common__btn--txt">campaign一覧へ</span>
                      <span class="common__btn--arrow"></span>
                    </a>
                </div>
            </div>

          </article>

        <?php endwhile; ?>
      <?php endif; ?>

    </div>
  </section>
  <!-- questions呼び出し -->
<?php get_template_part('template-parts/questions'); ?>

</main>

<?php get_footer(); ?>
