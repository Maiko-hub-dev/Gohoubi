<?php get_header(); ?>
<main>
  <?php get_template_part('template-parts/first-view/course-first'); ?>

  <div class="course-type">
    <div class="course-list__inner inner-detail">
      <div class="course-type__inner">

        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
            <?php
            /*
             * 本文ブロックを読み取り、表示場所ごとに振り分ける
             * - 価格：  段落ブロックに追加CSSクラス「course__txt-content」（一覧ページと共通）
             * - 利用時間：段落ブロックに追加CSSクラス「course__time-content」
             * - 見出し： 本文の最初の見出しブロック → 「コースの楽しみ方」の見出しとして使う
             * - それ以外：「コースの楽しみ方」の本文として表示
             * カスタムフィールド course_price / course_time に値があれば、そちらを優先する
             */
            $course_price   = '';
            $course_time    = '';
            $course_heading = '';
            $course_body    = [];

            foreach (parse_blocks(get_the_content()) as $block) {
              if (empty($block['blockName'])) {
                // ブロック間の空白・改行は本文に残す
                $course_body[] = $block;
                continue;
              }

              $classes = preg_split('/\s+/', trim($block['attrs']['className'] ?? ''));

              if ($course_price === '' && $block['blockName'] === 'core/paragraph' && in_array('course__txt-content', $classes, true)) {
                $course_price = trim(wp_strip_all_tags(render_block($block)));
                continue;
              }

              if ($course_time === '' && $block['blockName'] === 'core/paragraph' && in_array('course__time-content', $classes, true)) {
                $course_time = trim(wp_strip_all_tags(render_block($block)));
                continue;
              }

              if ($course_heading === '' && $block['blockName'] === 'core/heading') {
                $course_heading = trim(wp_strip_all_tags(render_block($block)));
                continue;
              }

              $course_body[] = $block;
            }

            $meta_price = get_post_meta(get_the_ID(), 'course_price', true);
            $meta_time  = get_post_meta(get_the_ID(), 'course_time', true);

            if ($meta_price !== '') {
              $course_price = is_numeric($meta_price)
                ? '¥' . number_format((int) $meta_price)
                : $meta_price;
            }
            if ($meta_time !== '') {
              $course_time = $meta_time;
            }

            // 「（税込）」は小さく表示するため、金額と分ける
            $price_note = '';
            if (preg_match('/^(.*?)\s*([（(]税[込抜]み?[)）])\s*$/u', $course_price, $m)) {
              $course_price = $m[1];
              $price_note   = $m[2];
            }

            if ($course_heading === '') {
              $course_heading = 'コースの楽しみ方';
            }
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('course-single'); ?>>

              <div class="course-single__head">
                <span class="course-single__tag">COURSE</span>
                <h2 class="course-single__title"><?php the_title(); ?></h2>
                <?php if (has_excerpt()) : ?>
                  <p class="course-single__lead"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php endif; ?>
              </div>

              <?php if (has_post_thumbnail()) : ?>
                <div class="course-single__image">
                  <?php the_post_thumbnail('full', ['class' => 'course-single__img']); ?>
                </div>
              <?php endif; ?>

              <?php if ($course_price !== '' || $course_time !== '') : ?>
                <dl class="course-single__info">
                  <?php if ($course_price !== '') : ?>
                    <div class="course-single__info-item">
                      <dt class="course-single__info-label">料理（お一人様）</dt>
                      <dd class="course-single__info-value course-single__price">
                        <?php echo esc_html($course_price); ?>
                        <?php if ($price_note !== '') : ?>
                          <small class="course-single__price-note"><?php echo esc_html($price_note); ?></small>
                        <?php endif; ?>
                      </dd>
                    </div>
                  <?php endif; ?>
                  <?php if ($course_time !== '') : ?>
                    <div class="course-single__info-item">
                      <dt class="course-single__info-label">ご利用時間</dt>
                      <dd class="course-single__info-value"><?php echo esc_html($course_time); ?></dd>
                    </div>
                  <?php endif; ?>
                </dl>
              <?php endif; ?>

              <section class="course-single__section">
                <h3 class="course-single__section-title"><?php echo esc_html($course_heading); ?></h3>
                <div class="course-single__content">
                  <?php echo apply_filters('the_content', serialize_blocks($course_body)); ?>
                </div>
              </section>

              <!-- ページネーション（同じコース投稿の前後へ移動） -->
              <?php
              $prev_post = get_previous_post();
              $next_post = get_next_post();
              ?>
              <nav class="course__contents--jump pagination course-type__page" aria-label="コースの前後の記事">
                <?php if ($prev_post) : ?>
                  <a class="prev page-links" href="<?php echo esc_url(get_permalink($prev_post)); ?>" rel="prev"
                     aria-label="前のコース：<?php echo esc_attr(get_the_title($prev_post)); ?>"></a>
                <?php else : ?>
                  <span class="prev page-links is-disabled" aria-hidden="true"></span>
                <?php endif; ?>

                <?php if ($next_post) : ?>
                  <a class="next page-links" href="<?php echo esc_url(get_permalink($next_post)); ?>" rel="next"
                     aria-label="次のコース：<?php echo esc_attr(get_the_title($next_post)); ?>"></a>
                <?php else : ?>
                  <span class="next page-links is-disabled" aria-hidden="true"></span>
                <?php endif; ?>
              </nav>

            </article>

          <?php endwhile; ?>
        <?php else : ?>
          <p>記事が投稿されていません</p>
        <?php endif; ?>

      </div>

      <!-- サイドバー -->
      <?php get_sidebar(); ?>
    </div>
  </div>

  <!-- questions呼び出し -->
  <?php get_template_part('template-parts/questions'); ?>
</main>
<?php get_footer(); ?>
