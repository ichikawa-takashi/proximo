<?php
get_header();

$video_pc    = get_field('fv_video_pc') ?: get_theme_file_uri('video/fv_pc.mp4');
$video_sp    = get_field('fv_video_sp') ?: get_theme_file_uri('video/fv_sp.mp4');
$about_link  = get_field('about_link');
$global      = get_field('global_link');
$brands      = proximo_get_brands();
$row_classes = proximo_brand_row_classes(count($brands));
?>

<main>
  <section class="fv" aria-label="メインビジュアル">
    <video class="fv__video" autoplay muted loop playsinline preload="auto">
      <source src="<?php echo esc_url($video_pc); ?>" type="video/mp4" media="(min-width: 768px)">
      <source src="<?php echo esc_url($video_sp); ?>" type="video/mp4">
    </video>
  </section>

  <section class="about" id="about">
    <div class="about__inner">
      <div class="about__body">
        <h2 class="about__title fade-up js-fade-up"><?php proximo_text(get_field('about_title')); ?></h2>
        <p class="about__text fade-up js-fade-up"><?php proximo_text(get_field('about_text')); ?></p>
        <?php if ($about_link) : ?>
          <a class="about__more fade-up js-fade-up" <?php proximo_link_attrs($about_link); ?>>
            <span class="about__more-text"><?php echo esc_html($about_link['title']); ?></span>
            <svg class="about__more-arrow" viewBox="0 0 70 30" fill="none" aria-hidden="true">
              <path class="about__more-line" d="M0 15.4H55" stroke="currentColor" stroke-width=".83" />
              <circle cx="55" cy="15" r="14.75" stroke="currentColor" stroke-width=".5" />
              <circle cx="54.5" cy="15.4" r="2.5" fill="currentColor" />
            </svg>
          </a>
        <?php endif; ?>
      </div>
      <div class="about__stack js-stack">
        <?php
        // 1枚目だけ最初から表示し、2・3枚目はスクロールで重なる
        foreach ([1, 2, 3] as $i) {
            $class = "about__card about__card--0{$i} js-stack-card" . ($i === 1 ? ' fade-up js-fade-up' : '');
            proximo_image(get_field("about_image_{$i}"), $class);
        }
        ?>
      </div>
    </div>
  </section>

  <?php if ($brands) : ?>
    <section class="brands" id="brands">
      <h2 class="brands__title fade-up js-fade-up"><?php proximo_text(get_field('brands_title')); ?></h2>
      <div class="brands__slider swiper js-brands-slider">
        <ul class="brands__list swiper-wrapper">
          <?php foreach ($brands as $i => $brand) : ?>
            <li class="brands__item<?php echo $row_classes[$i] ?? ''; ?> swiper-slide fade-up js-fade-up">
              <a class="brands__link" href="<?php echo esc_url(get_category_link($brand)); ?>">
                <h3 class="brands__name"><?php echo esc_html($brand->name); ?></h3>
                <div class="brands__img-wrap">
                  <?php proximo_image(get_field('card_image', $brand), 'brands__img', ['alt' => $brand->name, 'placeholder' => true]); ?>
                </div>
                <div class="brands__body">
                  <p class="brands__text"><?php proximo_text(get_field('card_text', $brand)); ?></p>
                  <span class="brands__more">
                    <span class="brands__more-text">詳しく見る</span>
                    <svg class="brands__more-arrow" viewBox="0 0 70 30" fill="none" aria-hidden="true">
                      <path class="brands__more-line" d="M0 15.4H55" stroke="currentColor" stroke-width=".83" />
                      <circle cx="55" cy="15" r="14.75" stroke="currentColor" stroke-width=".5" />
                      <circle cx="54.5" cy="15.4" r="2.5" fill="currentColor" />
                    </svg>
                  </span>
                </div>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($global) : ?>
    <section class="global">
      <a class="global__link fade-up js-fade-up" <?php proximo_link_attrs($global); ?>>
        <span class="global__text"><?php echo esc_html($global['title']); ?></span>
        <svg class="global__arrow global__arrow--sp" viewBox="0 0 70 30" fill="none" aria-hidden="true">
          <path class="global__arrow-line" d="M0 15.4H55" stroke="currentColor" stroke-width=".83" />
          <circle cx="55" cy="15" r="14.75" stroke="currentColor" stroke-width=".5" />
          <circle cx="54.5" cy="15.4" r="2.5" fill="currentColor" />
        </svg>
        <svg class="global__arrow global__arrow--pc" viewBox="0 0 100 43" fill="none" aria-hidden="true">
          <path class="global__arrow-line" d="M0 21.3H79" stroke="currentColor" stroke-width="1.5" />
          <circle cx="78.5" cy="21.5" r="20.75" stroke="currentColor" stroke-width="1.5" />
          <circle cx="79" cy="21.3" r="3.3" fill="currentColor" />
        </svg>
      </a>
    </section>
  <?php endif; ?>

  <?php proximo_gallery('post', get_queried_object_id(), 'gallery'); ?>
</main>

<?php get_footer();
