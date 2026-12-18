<?php get_header(); ?>
<main>
     <div class="first-view js-first-view campaign-view is-visible">
        <div class="first-view__inner view campaign-view__inner">
          <picture>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/campaign03.webp")); ?>" />
            <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/campaign03.webp")); ?>" alt="" />
          </picture>
        </div>
          <div class="view__title diving-title campaign-title">
          <h1 class="campaign-title__main">キャンペーン</h1>
        </div>
        <?php breadcrumbs(); ?>
     </div>
   <!-- パンくずリスト -->
      <div class="campaign-type">

      <!-- コンテンツ部分 -->
        <div class="campaign-type__wrapper">
            <!-- カテゴリー一覧 -->
        <?php
        $taxonomy = 'campaign_category';

        $campaign_terms = [
            'anniversary' => '記念日',
            'pointcard'   => 'ポイント企画',
            'birthday'    => '誕生日祝い',
            'child-lucky' => 'お子様連れの方',
        ];

        $archive_url = get_post_type_archive_link('campaign');
        ?>

<ul class="campaign-type__tablist">
    <li>
        <?php if (is_post_type_archive('campaign')) : ?>
            <span class="is-active" aria-current="page">ALL</span>
        <?php elseif ($archive_url) : ?>
            <a href="<?php echo esc_url($archive_url); ?>">ALL</a>
        <?php endif; ?>
    </li>

    <?php foreach ($campaign_terms as $slug => $label) : ?>
        <?php
        $term = get_term_by('slug', $slug, $taxonomy);

        if (!$term) {
            continue;
        }

        $term_url = get_term_link($term);

        if (is_wp_error($term_url)) {
            continue;
        }
        ?>
        <li>
            <?php if (is_tax($taxonomy, $slug)) : ?>
                <span class="is-active" aria-current="page">
                    <?php echo esc_html($label); ?>
                </span>
            <?php else : ?>
                <a href="<?php echo esc_url($term_url); ?>">
                    <?php echo esc_html($label); ?>
                </a>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
      <?php if (have_posts()) : ?>
        <div class="campaign-types__cards">
              <?php while (have_posts()) : the_post(); ?>

             <a href="<?php the_permalink(); ?>" class="campaign-type__card">
             
                  <div class="campaign-types__image">
                      <?php
                      if (has_post_thumbnail()) {
                        the_post_thumbnail('full', [
                          'class' => 'campaign-types__img',
                          'alt'   => get_the_title(),     ]);
                      }  ?>
                  </div>
<?php
$campaign_body    = apply_filters('the_content', get_the_content());
$campaign_heading = get_the_title();

                // 本文の最初の h1 をカード見出しに使う。
                // h1 がない過去の投稿では、従来どおり最初の h2 を使う。
                foreach (['h1', 'h2'] as $tag) {
                    $pattern = "~<{$tag}\\b[^>]*>(.*?)</{$tag}\\s*>~is";

                    if (preg_match($pattern, $campaign_body, $matches)) {
                        $heading_text = trim(wp_strip_all_tags($matches[1]));
                        $campaign_body = preg_replace($pattern, '', $campaign_body, 1);

                        if ($heading_text !== '') {
                            $campaign_heading = $heading_text;
                            break;
                        }
                    }
                }

                // 過去の投稿に残っている h3 は、一覧の説明文から取り除く。
                $campaign_body = preg_replace(
                    '~<h3(?=\s|>)[^>]*>.*?</h3\s*>~is',
                    '',
                    $campaign_body
                );
                ?>

                    <div class="campaign__types--title">
                    <h2 class="campaign__type-subtitle">
                        <?php echo esc_html(wp_html_excerpt($campaign_heading, 15, '...')); ?>
                    </h2>
                    </div>

                    <div class="campaign__type--age">
                    <?php echo $campaign_body; ?>
                    </div>
                </a>
                <?php endwhile; ?>
                </div>
              </div>
            <?php wp_reset_postdata(); ?>
              <?php else : ?>
                  <p>記事が投稿されていません</p>
              <?php endif; ?>
            </div>

      <!-- サブループ終わり -->

      </div>
      <!-- questions呼び出し -->
<?php get_template_part('template-parts/questions'); ?>

</main>
<?php get_footer(); ?>
