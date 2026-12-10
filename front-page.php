<?php get_header(); ?>
<main class="home">
      <div class="first-view js-first-view">
        <div class="first-view__inner view">
          <div class="swiper view__swiper">
            <div class="swiper-wrapper view__wrapper">
              <div class="swiper-slide">
                <picture>
                  <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/silver-plate.webp")); ?>" />
                  <img src="<?php echo esc_url(get_theme_file_uri("/image-webp/silver-plate.webp")); ?>" alt="美味しそうな焼肉が網に乗っている" />
                </picture>
              </div>
              <div class="swiper-slide">
                <picture>
                  <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/restaurants.webp")); ?>" />
                  <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/restaurants.webp")); ?>" alt="レストラン" />
                </picture>
              </div>
              <div class="swiper-slide">
                <picture>
                  <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image-webp/premium-meet.webp")); ?>" />
                  <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/premium-meet.webp")); ?>" alt="プレミアムなお肉" />
                </picture>
              </div>
              <div class="swiper-slide">
                <picture>
                  <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image-webp/campaign00.webp")); ?>" />
                  <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/campaign00.webp")); ?>" alt="ようこそ" />
                </picture>
              </div>
            </div>
          </div>
          <div class="view__title diving-title">
            <h1 class="diving-title__main">ごほうびビュッフェ</h1>
            <div class="diving-title__sub">Treat&nbsp; Meets</div>
          </div>
        </div>
      </div>
      <section class="campaign">
        <div class="campaign__inner">
          <div class="campaign__container">
            <div class="campaign__wrapper">
              <div class="campaign__head">
                <p class="campaign__subtitle">campaign</p>
                <h2 class="campaign__title common-title">キャンペーン</h2>

                <div class="campaign__navigation">
                  <div class="campaign-button-prev campaign-btn"></div>
                  <div class="campaign-button-next campaign-btn"></div>
                </div>
              </div>
              <div class="campaign__contents contents__inner campaign__slider">
                <div class="contents__inner swiper2">
                  <div class="swiper-wrapper swiper2-wrapper slide">
                    <!-- ここから表示 -->
                     <?php
  $campaign_query = new WP_Query([
      'post_type'      => 'campaign',
      'posts_per_page' => 8,
      'post_status'    => 'publish',
      'no_found_rows'  => true,
  ]);
  ?>

    <?php while ($campaign_query->have_posts()) : ?>
      <?php $campaign_query->the_post(); ?>

      <a
        href="<?php echo esc_url(get_permalink()); ?>"
        class="swiper-slide slide-content campaign__swiper-slide"
      >
        <?php if (has_post_thumbnail()) : ?>
          <?php
          the_post_thumbnail('large', [
              'class' => 'slide-content-img',
          ]);
          ?>
        <?php endif; ?>
      <?php
      $campaign_body = apply_filters('the_content', get_the_content());

      // 管理画面で入力した最初の h2 を、トップのカードでは h3 として表示する
      $campaign_body = preg_replace(
          '~<h2(?=\s|>)([^>]*)>(.*?)</h2\s*>~is',
          '<h3$1>$2</h3>',
          $campaign_body,
          1
      );
      ?>

          <div class="slide__block">
            <div class="slide__block--titles">
              <?php $campaign_terms = get_the_terms(get_the_ID(), 'campaign_category'); ?>

              <?php if (!is_wp_error($campaign_terms) && !empty($campaign_terms)) : ?>
                <div class="slide__block-title">
                  <?php echo esc_html($campaign_terms[0]->name); ?>
                </div>
              <?php endif; ?>

              <p class="slide__block-txt">
              <?php echo $campaign_body; ?>
              </p>
            </div>


          </div>
      </a>

    <?php endwhile; ?>

    <?php wp_reset_postdata(); ?>
                  </div>
              </div>
              <!-- more button  -->
              <div class="common__btn-wrap campaign__viewmore">
                  <a
                    href="<?php echo esc_url(get_post_type_archive_link('campaign')); ?>"
                    class="campaign__btn common__btn campaign__viewmore-btn"
                  >
                    <span class="campaign__btn--text common__btn--txt">view&nbsp;</span>
                    <span class="campaign__btn--text common__btn--txt__down">more</span>
                    <span class="common__btn--arrow"></span>
                  </a>
              </div>
            </div>
          </div>
        </div>
        </div>
      </section>
      <section class="corner">
        <div class="corner__inner inner inner--corner">
          <div class="corner__container">
            <div class="corner__head">
              <p class="corner__subtitle">corner</p>
              <h2 class="corner__title common-title">コーナー紹介</h2>
            </div>
            <div class="corner-type">
               <div class="corner__types-illust"></div>
               <div class="corner__types-illust2"></div>
            <div class="corner__wrapper">
           <!-- ここにコンテンツが入る -->
            <div class="corner__cards">
              <div class="corner__card">
                <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/corner01.webp")); ?>" alt="">
                 <p class="corner-type__content"><span>&#9733;</span>射的コーナーには、人気キャラクターあり!!</p>
                 <p class="corner-type__content">トレンドちいまんや、もけもん、ドラねこえもんなど今話題の可愛いキャラクターが勢揃い!!</p>
              </div>
              <div class="corner__card">
                <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/corner02.webp")); ?>" alt="">
                <p class="corner-type__content"><span>&#9733;</span>ヨーヨー釣りは5回につきもう一回おまけ！</p>
                <p class="corner-type__content">もしかしたら大当たりヨーヨーが貰えるかも!?<br>5個に一つの確率であの子が入っているかも</p>
              </div>
              <div class="corner__card">
                <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/corner03.webp")); ?>" alt="">
                 <p class="corner-type__content"><span>&#9733;</span>トレーディングカードがもらえる！！</p>
                 <p class="corner-type__content">ポイントが溜まった方、もしくはプレミアムコースプラス一品でトレーディングカードがもらえます。<br>中身は開けてからのお楽しみ！</p>
              </div>
              <div class="corner__card">
                <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/corner04.webp")); ?>" alt="">
                <p class="corner-type__content"><span>&#9733;</span>小さなお子様も安心 ^ v ^/"キッズコーナー</p>
                <p class="corner-type__content">賑やかなことろは少しニガテ・・というお子様に安心してお過ごしいただけるキッズコーナー。お子様専用のおままごとキッチンもございます。<br>ごゆっくりお過ごしいただけます。</p>
              </div>
            </div>
                  </div>
              <div class="corner__types-illust3"></div>
              <div class="corner__types-illust4"></div>
            </div>

            <!-- view more -->
             <div class="corner__btn-wrap common__btn-wrap">
  <a href="<?php echo esc_url(home_url('/corner/')); ?>"
     class="common__btn corner__btn blog__viewmore-btn">
    <span class="common__btn--txt blog__btn--txt">view&nbsp;</span>
    <span class="common__btn--txt__down">more</span>
    <span class="common__btn--arrow"></span>
  </a>
</div>
        <!-- サイドバーはなし -->
      </div></div>
        </div>
      </section>
<section class="course__sec">
  <div class="course__inner inner inner--course">
    <div class="course__wrapper">
     
      <div class="course__titles">
        <p class="course__subtitle">course</p>
        <h2 class="common-title">コース</h2>
      </div>

      <div class="course__cards">
        <?php
        // 各タクソノミーから最新のコースを１件ずつ取得
        // コースカテゴリー内のタームを表示順に指定
        $course_terms = ['sweet', 'korian', 'premiumn'];

        foreach ($course_terms as $index => $term_slug) :

          $course_query = new WP_Query([
            'post_type'      => 'course',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
            'tax_query'      => [
              [
                'taxonomy' => 'sweets',
                'field'    => 'slug',
                'terms'    => $term_slug,
              ],
            ],
          ]);

          $card_class = 'course__card';

          if ($index === 1) {
            $card_class .= ' course__card-next';
          } elseif ($index === 2) {
            $card_class .= ' course__card-third';
          }

          if ($course_query->have_posts()) :
            while ($course_query->have_posts()) :
              $course_query->the_post();
        ?>

              <a
                href="<?php the_permalink(); ?>"
                class="<?php echo esc_attr($card_class); ?>"
              >
                <div class="course__card-images">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php
                    the_post_thumbnail('medium_large', [
                      'class' => 'course__card--image',
                    ]);
                    ?>
                  <?php endif; ?>
                </div>

                <div class="course__card--contents">
                  <div class="course__card--titles">
                     <p class="course__type-content">
                          <?php the_title(); ?>
                      </p>
                    <?php
                    // 投稿本文を取得
                    $course_content = get_the_content();

                    // 本文内の最初のh3から文字を取得
                    $course_heading = '';

                    if (preg_match('/<h3\b[^>]*>(.*?)<\/h3>/is', $course_content, $matches)) {
                        $course_heading = trim(wp_strip_all_tags($matches[1]));
                    }
                    ?>

                    <?php if ($course_heading !== '') : ?>
                      <h3 class="course__type-content">
                        <?php echo esc_html($course_heading); ?>
                      </h3>
                    <?php endif; ?>
                  </div>

                  <?php
                    // 本文から、タイトル横に表示した最初のh3を除く
                    $course_description = preg_replace(
                        '/<h3\b[^>]*>.*?<\/h3>/is',
                        '',
                        $course_content,
                        1
                    );

                    // ショートコードとHTMLタグを除いて説明文にする
                    $course_description = wp_strip_all_tags(
                        strip_shortcodes($course_description),
                        true
                    );
                    ?>

                    <p class="blog__card--txt">
                      <?php
                      echo esc_html(
                          wp_trim_words($course_description, 60, '…')
                      );
                      ?>
                    </p>
                </div>
              </a>

        <?php
            endwhile;
          endif;

          wp_reset_postdata();
        endforeach;
        ?>
      </div> <div class="course__types-illust"></div>
               <div class="course__types-illust2"></div>

      <!-- view more -->
      <div class="course__btn-wrap common__btn-wrap">
        <?php
        $course_archive_url = get_post_type_archive_link('course');
        ?>

        <?php if ($course_archive_url) : ?>
          <a
            href="<?php echo esc_url($course_archive_url); ?>"
            class="common__btn course__btn course__viewmore-btn"
          >
            <span class="common__btn--txt course__btn--txt">view&nbsp;</span>
            <span class="common__btn--txt__down">more</span>
            <span class="common__btn--arrow"></span>
          </a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>
 <!-- ブログ -->

<section class="blog">
  <div class="blog__inner inner inner--blog">
    <div class="blog__illust"></div>
    <div class="blog__container">
      <div class="blog__wrapper">
        <div class="blog__titles">
          <p class="blog__subtitle">blog</p>
          <h2 class="common-title">ブログ</h2>
        </div>

        <div class="blog__cards">
          <?php
          // 表示したいカテゴリーのスラッグ
          $blog_categories = ['experience', 'Community', 'activity'];

          foreach ($blog_categories as $index => $category_slug) :

            $blog_query = new WP_Query([
              'post_type'      => 'post',
              'posts_per_page' => 1,
              'category_name'  => $category_slug,
              'post_status'    => 'publish',
              'orderby'        => 'date',
              'order'          => 'DESC',
              'no_found_rows'  => true,
            ]);

            if ($blog_query->have_posts()) :
              while ($blog_query->have_posts()) :
                $blog_query->the_post();

                // 既存のCSSクラスを維持
                $card_class = 'blog__card';

                if ($index === 1) {
                  $card_class .= ' blog__card-next';
                } elseif ($index === 2) {
                  $card_class .= ' blog__card-third';
                }
          ?>

          <a href="<?php the_permalink(); ?>"
             class="<?php echo esc_attr($card_class); ?>">

            <div class="blog__card-images">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium_large', [
                  'class' => 'blog__card--image',
                  'alt'   => esc_attr(get_the_title()),
                ]); ?>
              <?php else : ?>
                <img
                  src="<?php echo esc_url(get_theme_file_uri('/images/common/NoImage.jpg')); ?>"
                  class="blog__card--image"
                  alt=""
                />
              <?php endif; ?>
            </div>

            <div class="blog__card--contents">
              <div class="blog__card--titles">
                <time
                  class="blog__card-date"
                  datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                  <?php echo esc_html(get_the_date('Y年m月d日')); ?>
                </time>

                <p class="blog__card-title">
                  <?php the_title(); ?>
                </p>
              </div>

              <p class="blog__card--txt">
                <?php
                echo esc_html(
                  wp_trim_words(
                    get_the_excerpt(),
                    60,
                    '…'
                  )
                );
                ?>
              </p>
            </div>
          </a>

          <?php
              endwhile;
            endif;

            wp_reset_postdata();

          endforeach;
          ?>
        </div>

        <!-- view more -->
        <div class="blog__btn-wrap common__btn-wrap">
          <?php
          $blog_page_id = get_option('page_for_posts');
          ?>
          <?php if ($blog_page_id) : ?>
            <a href="<?php echo esc_url(get_permalink($blog_page_id)); ?>"
               class="common__btn blog__btn blog__viewmore-btn">
              <span class="common__btn--txt blog__btn--txt">view&nbsp;</span>
              <span class="common__btn--txt__down">more</span>
              <span class="common__btn--arrow"></span>
            </a>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
  <div class="blog__fishes-illust"></div>
</section>

<section class="voice">
  <div class="voice__inne r inner inner--voice">
    <div class="voice__container">
      <div class="voice__wrapper">
  <div class="voice__titles">
    <p class="voice__subtitle">voice</p>
    <h2 class="voice__title common-title">お客様の声</h2>
  </div>

<?php
$voice_query = new WP_Query([
  'post_type'      => 'voice',
  'posts_per_page' => 2,
  'post_status'    => 'publish',
  'orderby'        => 'date',
  'order'          => 'DESC',
  'no_found_rows'  => true,
]);
?>

<div class="voice__cards">
  <?php if ($voice_query->have_posts()) : ?>
    <?php while ($voice_query->have_posts()) : $voice_query->the_post(); ?>

      <?php
      // 投稿に設定されているターム名を取得
      $voice_labels = [];

      foreach (['meet', 'birthday'] as $taxonomy) {
        $terms = get_the_terms(get_the_ID(), $taxonomy);

        if (!is_wp_error($terms) && !empty($terms)) {
          foreach ($terms as $term) {
            $voice_labels[] = $term->name;
          }
        }
      }

      // 年代・性別と2枚目の装飾
      $voice_age = get_post_meta(get_the_ID(), 'voice_age', true);
      $is_second = ($voice_query->current_post === 1);

      // 見出しと抜粋の初期値
      $voice_card_title = get_the_title();
      $voice_excerpt = get_the_excerpt();
      $voice_body = get_the_content();
      $voice_heading_pattern = '/<h3\b[^>]*>(.*?)<\/h3\s*>/is';

      if (preg_match($voice_heading_pattern, $voice_body, $voice_match)) {
        $voice_heading = trim(
          html_entity_decode(
            wp_strip_all_tags($voice_match[1]),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
          )
        );

        if ($voice_heading !== '') {
          $voice_card_title = $voice_heading;

          if (!has_excerpt()) {
            // 見出しに使った最初の h3 だけを抜粋用の本文から除く
            $voice_body = preg_replace($voice_heading_pattern, '', $voice_body, 1);
            $voice_excerpt = wp_strip_all_tags(strip_shortcodes($voice_body), true);
          }
        }
      }
      ?>

      <a
        href="<?php the_permalink(); ?>"
        class="voice__card"
      >
        <div class="voice__card--who">
          <div class="voice__card--contents">
            <div class="voice__card--titles<?php echo $is_second ? ' voice__card--titles2' : ''; ?>">
              <div class="voice__card-heading voice__active<?php echo $is_second ? ' voice__active2' : ''; ?>">

                <?php if ($voice_age !== '') : ?>
                  <p class="voice__card-age<?php echo $is_second ? ' voice__card-age-fan' : ''; ?>">
                    <?php echo esc_html($voice_age); ?>
                  </p>
                <?php endif; ?>

                <?php if (!empty($voice_labels)) : ?>
                  <p class="voice__active-content<?php echo $is_second ? ' voice__active-content-fan' : ''; ?>">
                    <?php echo esc_html(implode('／', array_unique($voice_labels))); ?>
                  </p>
                <?php endif; ?>

              </div>

              <h3 class="voice__card-title voice__card-title-next">
                <?php echo esc_html($voice_card_title); ?>
              </h3>
            </div>

            <div class="js-color-slide voice__card--image">
              <div class="info-colorbox"></div>

              <?php if (has_post_thumbnail()) : ?>
                <?php
                the_post_thumbnail('large', [
                  'class' => 'info-color-image',
                ]);
                ?>
              <?php else : ?>
                <img
                  src="<?php echo esc_url(get_theme_file_uri('/images/common/NoImage.jpg')); ?>"
                  class="info-color-image"
                  alt=""
                />
              <?php endif; ?>
            </div>
          </div>
        </div>

        <p class="voice__card--txt">
          <?php echo esc_html(wp_trim_words($voice_excerpt, 120, '…')); ?>
        </p>
      </a>

    <?php endwhile; ?>
  <?php endif; ?>
</div>

<?php wp_reset_postdata(); ?>

  <?php $voice_archive_url = get_post_type_archive_link('voice'); ?>

  <?php if ($voice_archive_url) : ?>
    <div class="voice__btn-wrap common__btn-wrap">
      <a
        href="<?php echo esc_url($voice_archive_url); ?>"
        class="common__btn voice__btn voice__viewmore-btn"
      >
        <span class="common__btn--txt voice__btn--txt">view&nbsp;</span><span class="common__btn--txt__down">more</span>
        <span class="common__btn--arrow"></span>
      </a>
    </div>
  <?php endif; ?>
</div>
            <div class="voice__illust"></div>
          </div>
        </div>
      </section>
<!-- questions呼び出し     -->
<?php get_template_part('questions'); ?>
      <!-- トップへ戻る -->
      <div class="pagetop">
        <a href="#top">
          <span></span>
        </a>
      </div>
<!-- questions呼び出し -->
<?php get_template_part('/template-parts/questions'); ?>
</main>
<?php get_footer(); ?>
