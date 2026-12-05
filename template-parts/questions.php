<?php get_header(); ?>
<main>
    <section class="contact">
        <div class="contact__illust"></div>
        <div class="contact__inner inner inner--contact">
          <div class="contact__container">
            <div class="contact__wrapper">
              <div class="contact__titles">
                <h2 class="contact__head">
                  <img src="<?php echo esc_url(get_theme_file_uri("/image-webp/treat-meet.webp")); ?>" alt="ごほうびビュッフェ" class="contact__title-green" />
                </h2>
                <div class="contact__descriptions">
                  <div class="contact__content">
                    <span class="contact__description">石川県金沢市1-1</span>
                    <span class="contact__description contact__tel">TEL:<span class="contact__telphone">0120-000-0000</span></span>
                    <span class="contact__description contact__time">営業時間:10:30-22:00</span>
                    <span class="contact__description contact__time">定休日:毎週火曜日</span>
                  </div>
                  <div class="contact__map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30521.39975396527!2d136.61947027454602!3d36.60576159704362!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5ff9cca29dd782ed%3A0xb5e26ee4f4a243ce!2z6YeR5rKi5rW344G_44KJ44GE5Zuz5pu46aSo!5e0!3m2!1sja!2sjp!4v1796464441021!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                  </div>
                </div>
              </div>
              <div class="contact__btns">
                <div class="contact__btns--wrapper">
                  <p class="contact__guide">ご予約・お問い合わせはコチラ</p>
                  <!-- ボタン -->
                  <div class="contact__btn-wrap common__btn-wrap">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="common__btn contact__btn contact__viewmore-btn">
                      <span class="common__btn--txt contact__btn--txt">contact&nbsp;</span><span class="common__btn--txt__down">us</span>
                      <span class="common__btn--arrow"></span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
</main>
<?php get_footer(); ?>
