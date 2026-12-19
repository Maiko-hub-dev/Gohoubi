<?php get_header(); ?>
<main>
     <div class="first-view js-first-view voice-view is-visible">
        <div class="first-view__inner view voice-view__inner">
          <picture>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image/webp/voice-fv.webp")); ?>" />
            <img src="<?php echo esc_url(get_theme_file_uri("/image/webp/voice-fv.webp")); ?>" alt="お客様の声" />
          </picture>
        </div>
          <div class="view__title diving-title voice-title">
          <h1 class="voice-title__main">口コミ</h1>
        </div>
        <?php breadcrumbs(); ?>
     </div>
   <!-- パンくずリスト -->
      <div class="voice-type">
        <div class="voice-list__inner inner-detail">
          
       
      </div>
      <!-- コンテンツ部分 -->
        <div class="voice-type__wrapper">
          <div class="">
       <!-- ここからサブループ -->
        <?php
          $args = [
              "post_type" => "voice",
              "posts_per_page" => 6,
              'post_status'    => 'publish',
          ];
          $the_query = new WP_Query($args);
          ?>
          <?php if ($the_query->have_posts()) : ?>
            <div class="voice-type__cards">
                 <div class="voice__card--gourmet">
            <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
             <a href="<?php the_permalink(); ?>" class="voice-type__card">
                  <div class="voice__type--titles">
                    <div class="voice__type--heading voice__active">
                      <?php $voice_age = buffe_get_voice_age(); ?>
                      <?php if ($voice_age !== '') : ?>
                        <p class="voice__type--age"><?php echo esc_html($voice_age); ?></p>
                      <?php endif; ?>
                      <?php $voice_terms = get_the_terms(get_the_ID(), 'voice_category'); ?>

                      <?php if (!empty($voice_terms) && !is_wp_error($voice_terms)) : ?>
                        <?php foreach ($voice_terms as $voice_term) : ?>
                          <span class="voice__type-content"><?php echo esc_html($voice_term->name); ?></span>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </div>
                    <!-- ヘディングの横並び -->
                    <h2 class="voice__card-title voice__card-title-next"><?php the_title(); ?></h2>
                    <!-- ここまでヘディングの左側 -->
                  </div>
                  <div class="voice-types__image">
                      <?php
                      if (has_post_thumbnail()) {
                        the_post_thumbnail('full', [
                          'class' => 'voice-types__img',
                          'alt'   => get_the_title(),
                        ]);
                      }
                      ?>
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


<!-- カテゴリー一覧 -->
<ul class="voice-type__tablist">
  <!-- ALL -->
  <li class="voice__tabAll">
    <?php if (is_post_type_archive('voice')) : ?>
      <span>all</span>
    <?php else : ?>
      <a href="<?php echo esc_url(get_post_type_archive_link('voice')); ?>">
        all
      </a>
    <?php endif; ?>
  </li>
<?php foreach (['meet', 'birthday'] as $slug) : ?>
  <?php
  $term = get_term_by('slug', $slug, 'voice_category');

  if (!$term) {
      continue;
  }

  $term_link = get_term_link($term);

  if (is_wp_error($term_link)) {
      continue;
  }
  ?>
  <li class="voice__type-content">
    <a href="<?php echo esc_url($term_link); ?>">
      <?php echo esc_html($term->name); ?>
    </a>
  </li>
<?php endforeach; ?>

</ul>

        </div>
     
      <!-- サブループ終わり -->
        </div>
      </div>
      <!-- questions呼び出し -->
<?php get_template_part('template-parts/questions'); ?>

</main>
<?php get_footer(); ?>
