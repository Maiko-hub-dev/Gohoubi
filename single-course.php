<?php get_header(); ?>
<main>
        <div class="first-view js-first-view course-view is-visible">
        <div class="first-view__inner view course-view__inner">
          <picture>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image-webp/fv.webp")); ?>" />
            <img src="<?php echo esc_url(get_theme_file_uri("/image-webp/fv-1.webp")); ?>" alt="" />
          </picture>
        </div>
        <div class="view__title diving-title course-title">
          <h1 class="course-title__main"><?php the_title(); ?></h1>
        </div>
        <?php breadcrumbs(); ?>
    </div>
     <div class="course-type">
        <div class="course-list__inner inner-datail">
          <div class="course-type__inner">
            <?php if (have_posts()) : ?>
                 <?php while (have_posts()) : the_post(); ?>
            <div class="course__types-illust"></div>
            <div <?php post_class('course-type__wrapper'); ?>>
 
              <div class="course-type__titles">
                <time datetime="<?php the_time('Y-m-d'); ?>" class="course-type__date"><?php echo get_the_date('Y.m.d'); ?></time>
                <h2><?php the_title(); ?></h2>
              </div>
        
              <div class="course-type__article">
              <?php if (has_post_thumbnail()) : ?>
                <?php
                the_post_thumbnail('full', [
                  'class' => 'course-type__article--img',
                ]);
                ?>
              <?php endif; ?>

              <div class="course-type__text">
                <?php the_content(); ?>
              </div>
            </div>

            <!-- 各カテゴリーへ遷移する -->

            <?php
            $categories = get_categories([
                    'slug' => ['sweet', 'premiumn', 'korian'],
                    'hide_empty' => false,
                ]);
            if (!empty($categories)) :
            ?>
        <ul class="course-lists">
            <?php foreach ($categories as $category) : ?>
            <li class="course-list">
                <img
                src="<?php echo esc_url(get_theme_file_uri('/image-webp/cat.webp')); ?>"
                class="course-list__logo"
                alt="猫のアイコン"
                />
                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
                <?php echo esc_html($category->name); ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

              <p class="course-type__description">ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。ここにテキストが入ります。</p>
              <!-- ページネーション -->
              <nav class="course__contents--jump pagination course-type__page">
                <a class="prev page-links" href="#"></a>
                <a class="next page-links" href="#"></a>
              </nav>
              <?php endwhile; ?>
           </div>
           <?php else : ?>
             <p>記事が投稿されていません</p>
            </div>
              <?php endif; ?>
          </div>
              <!-- ここにサイドバーを表示する -->

        <?php get_sidebar(); ?>
        </div>
        
      </div>
      <!-- questions呼び出し -->
<?php get_template_part('template-parts/questions'); ?>
</main>
<?php get_footer(); ?>
