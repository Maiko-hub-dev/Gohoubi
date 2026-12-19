<?php get_header(); ?>
<main class="contact-error-page">
    <div class="first-view js-first-view contact-view is-visible">
        <div class="first-view__inner view contact-view__inner">
            <picture>
            <source media="(max-width: 767px)" srcset="<?php echo esc_url(get_theme_file_uri("/image-webp/fv_contact.webp")); ?>" />
            <img src="<?php echo esc_url(get_theme_file_uri("/image-webp/fv_contact.webp")); ?>" alt="" />
          </picture>
        </div>

        <div class="view__title diving-title contact-title">
          <h1 class="contact-title__main"><?php the_title(); ?></h1>
        </div>
        <?php breadcrumbs(); ?>
      </div>
      <!-- パンくずリスト -->
       
      <!-- 本文 -->
    <?php
    // お問い合わせページと同じ Contact Form 7 のフォーム（id="a9ecf88"）で送信する
    $cf7_form = null;
    if (function_exists('wpcf7_get_contact_form_by_hash')) {
      $cf7_form = wpcf7_get_contact_form_by_hash('a9ecf88');
    }
    if (!$cf7_form && function_exists('wpcf7_contact_form')) {
      $cf7_posts = get_posts([
        'post_type'      => 'wpcf7_contact_form',
        'title'          => 'お問い合わせ',
        'posts_per_page' => 1,
        'fields'         => 'ids',
      ]);
      if ($cf7_posts) {
        $cf7_form = wpcf7_contact_form($cf7_posts[0]);
      }
    }
    $cf7_id = $cf7_form ? (int) $cf7_form->id() : 0;

    // Contact Form 7 の項目（名前・種類・選択肢）を JS に渡し、送信時に項目名をそろえる
    $cf7_fields = [];
    if ($cf7_form) {
      foreach ($cf7_form->scan_form_tags() as $tag) {
        if (empty($tag->name)) {
          continue;
        }
        $cf7_fields[] = [
          'name'     => $tag->name,
          'basetype' => $tag->basetype,
          'required' => $tag->is_required(),
          'multiple' => $tag->basetype === 'checkbox' || $tag->has_option('multiple'),
          'values'   => array_values((array) $tag->values),
        ];
      }
    }
    ?>
    <div
      data-contact-error
      data-cf7-id="<?php echo esc_attr($cf7_id); ?>"
      data-cf7-endpoint="<?php echo esc_url(rest_url('contact-form-7/v1/contact-forms/' . $cf7_id . '/feedback')); ?>"
      data-cf7-unit-tag="<?php echo esc_attr('wpcf7-f' . $cf7_id . '-p' . get_the_ID() . '-o1'); ?>"
      data-cf7-version="<?php echo esc_attr(defined('WPCF7_VERSION') ? WPCF7_VERSION : ''); ?>"
      data-cf7-locale="<?php echo esc_attr(get_locale()); ?>"
      data-container-post="<?php echo esc_attr(get_the_ID()); ?>"
      data-cf7-fields="<?php echo esc_attr(wp_json_encode($cf7_fields)); ?>"
      data-thanks-url="<?php echo esc_url(home_url('/contact-thanks/')); ?>"
    >
   
      <div class="contact-list__inner inner-detail">
          <div class="contact__types-illust"></div>
          <div class="contact-type__neccesary neccesary">
              <p class="neccesary__text"><span>※</span>必須項目が入力されていません。<br class="u-mobile" /><span class="contact-type__space"></span>入力してください。</p>
            </div>
        <div class="contact-type contact-error">
          <div class="contact-type__inner">
            <div class="contact-type__wrapper">
              <div action="./send.php" class="contact__form error-form" method="post">
                <!-- 名前 -->
                <div class="contact__form--item">
                  <label for="name">お名前<span>必須</span> </label>

                  <input type="text" id="name" name="your-name" />
                </div>
                <!-- メールアドレス -->
                <div class="contact__form--item">
                  <label for="email">メールアドレス<span>必須</span> </label>
                  <input type="email" id="email" name="email" />
                </div>

                <!-- telnumber -->
                <div class="contact__form--item">
                  <label for="tel">電話番号<span>必須</span> </label>
                  <input type="tel" id="tel" name="tel" placeholder="000-0000-0000" />
                </div>
                <!-- お問い合わせの種類 -->
                <div class="contact__form--item contact__form--flex">
                  <label for="content"> お問い合せ項目<span>必須</span> </label>
                  <div class="contact__form--check">
                    <label class="checkbox">
                      <input class="checkbox_icon" id="content" type="checkbox" name="content[]" value="キャンペーンについて" />
                      キャンペーンについて
                    </label>
                    <label class="checkbox">
                      <input class="checkbox_icon" id="content-2" type="checkbox" name="content[]" value="コースについて" />
                      コースについて
                    </label>
                    <label class="checkbox">
                      <input class="checkbox_icon" id="content-3" type="checkbox" name="content[]" value="コーナーについて" />
                      コーナーについて
                    </label>
                  </div>
                </div>
                <!-- キャンペーンを選ぶ -->
                <div class="contact__form--item">
                  <!-- セレクトボックス全体を囲むコンテナ -->
                <div class="contact__error--selectbox">
                  <p id="category-label" class="contact__form--p">お好きな企画</p>

                  <div class="error-select">
                    <button
                      type="button"
                      class="error-select__trigger"
                      aria-labelledby="category-label category-value"
                      aria-expanded="false"
                      aria-controls="category-options"
                    >
                      <span id="category-value">商品カテゴリを選択してください</span>
                      <span class="error-select__arrow" aria-hidden="true"></span>
                    </button>

                    <div id="category-options" class="error-select__options" hidden>
                      <button type="button" data-value="">
                        商品カテゴリを選択してください
                      </button>
                      <button type="button" data-value="周年記念について">
                        周年記念について
                      </button>
                      <button type="button" data-value="ポイントカードについて">
                        ポイントカードについて
                      </button>
                      <button type="button" data-value="誕生日祝いについて">
                        誕生日祝いについて
                      </button>
                    </div>

                    <input type="hidden" name="category" value="">
                  </div>
                </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="contact__form--item form__text">
                  <label for="message">お問い合せ内容<span>必須</span> </label>

                  <textarea id="message" name="message"></textarea>
                </div>

                <!-- 個人情報 -->
                <div class="contact__form--privacy">
                  <div class="contact__form--flex flex">
                   <div class="contact__form--privacy">
                    <label class="privacy-label">
                      <input
                        type="checkbox"
                        name="privacy-consent"
                        value="1"
                        required
                      >
                      <span class="check-box" aria-hidden="true"></span>
                      <p class="contact__form--privacytext privacytext">個人情報の取り扱いについて同意のうえ送信します。</p>
                    </label>
          </div>
                  </div>
                </div>

                <!-- 送信結果のメッセージ -->
                <p class="contact-error__status" data-contact-error-status role="alert" hidden></p>

                <!-- ボタン -->
                <div class="common__btn-wrap send__viewmore error__send">
                  <a href="#" role="button" class="send__btn common__btn send__viewmore-btn error__send-btn" data-contact-error-submit>
                    <p class="error__send-inner">
                    <span class="send__btn--text common__btn--txt">送信する</span>
                    <span class="common__btn--arrow send__viewmore--after"></span>
                    </p>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
	 
     </div>
</main>
<?php get_footer(); ?>
