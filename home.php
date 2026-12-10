<?php get_header(); ?>
<main>
    <div class="first-view js-first-view blog-view is-visible">
        <div class="first-view__inner view blog-view__inner">
          <picture>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/blog-fv.webp")); ?>" />
            <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/blog-fv.webp")); ?>" alt="牛" />
          </picture>
        </div>
        <div class="view__title diving-title blog-title">
          <h1 class="blog-title__main">スタッフブログ</h1>
        </div>
        <?php breadcrumbs(); ?>
    </div>
    <div class="blog-type">
      <!-- パンくずリスト -->

      <div class="blog-list__inner">
        <div class="blog-type__inner">
          <div class="blog__types-illust"></div>
    <div class="blog-list__wrapper">
    <div class="blog-list__contents">
            <div class="blog-list__cards">

              <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                  <?php
                  $blog_content = get_the_content();
                  $blog_text = '';

                  if (preg_match('/<p\b[^>]*>(.*?)<\/p>/is', $blog_content, $matches)) {
                    $blog_text = wp_strip_all_tags($matches[1]);
                  }
                  ?>

                  <a href="<?php the_permalink(); ?>" class="blog__card">
                    <div class="blog__card-images">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', ['class' => 'blog__card--image']); ?>
                      <?php else : ?>
                        <img
                          class="blog__card--image"
                          src="<?php echo esc_url(get_theme_file_uri('/images/common/NoImage.jpg')); ?>"
                          alt="NoImage画像"
                        />
                      <?php endif; ?>
                      </div>

                      <div class="blog__card--contents">
                        <div class="blog__card--titles">
                          <time
                            class="blog__card-date"
                            datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"
                          >
                            <?php echo esc_html(get_the_date('Y.m.d')); ?>
                          </time>

                          <p class="blog__card--txt"><?php the_title(); ?></p>
                        </div>

                      <?php if ($blog_text !== '') : ?>
                        <p class="blog__card--txt">
                          <?php echo esc_html($blog_text); ?>
                        </p>
                      <?php endif; ?>
                    </div>
                  </a>

                <?php endwhile; ?>
              <?php else : ?>
                <p>記事が投稿されていません</p>
              <?php endif; ?>

            </div>
          </div>
        </div>
          <!-- ページネーション -->

       <!-- ページネーション -->

        <!-- ページネーション -->
        <div class="blog__contents--jump">
          <?php
          the_posts_pagination([
            'mid_size'  => 1,
            'prev_text' => '',
            'next_text' => '',
          ]);
          ?>
        </div>

                </div>
      <!-- ここにサイドバーを表示する -->

        <?php get_sidebar(); ?>

      </div>
    </div>

<!-- questions呼び出し -->
<?php get_template_part('template-parts/questions'); ?>
    <!-- トップへ戻る -->
    <div class="pagetop">
      <a href="#top">
        <span></span>
      </a>
    </div>
</main>
<?php get_footer(); ?>
