<?php
// ブランド（カテゴリー）ページ：DOBEL・RDLF共通
get_header();

$brand = get_queried_object();
$lead  = get_field('hero_lead', $brand);
$text  = get_field('hero_text', $brand);
$links = array_filter([get_field('hero_link_1', $brand), get_field('hero_link_2', $brand)]);
?>

<main>
  <section class="brand-hero brand-hero--<?php echo esc_attr($brand->slug); ?>" <?php proximo_bg_style(get_field('hero_image_pc', $brand), get_field('hero_image_sp', $brand)); ?>>
    <h1 class="brand-hero__title fade-up js-fade-up"><?php echo esc_html($brand->name); ?></h1>
    <?php if ($lead) : ?>
      <p class="brand-hero__lead fade-up js-fade-up"><?php proximo_text($lead); ?></p>
    <?php endif; ?>
    <?php if ($text) : ?>
      <p class="brand-hero__text fade-up js-fade-up"><?php proximo_text($text); ?></p>
    <?php endif; ?>
    <?php if ($links) : ?>
      <div class="brand-hero__links fade-up js-fade-up">
        <?php foreach ($links as $i => $link) : ?>
          <a class="brand-hero__link<?php echo $i === 1 ? ' brand-hero__link--product' : ''; ?>" <?php proximo_link_attrs($link); ?>>
            <span class="brand-hero__link-text"><?php echo esc_html($link['title']); ?></span>
            <svg class="brand-hero__link-icon" viewBox="0 0 15 15" fill="none" stroke="currentColor" aria-hidden="true">
              <path d="M6 2.5H.5v12h12V9" stroke-linejoin="round" />
              <path d="M7 .5h7.5V8M14.5 .5l-8 8" />
            </svg>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <?php if (have_posts()) : ?>
    <section class="products">
      <h2 class="products__title fade-up js-fade-up"><?php proximo_text(get_field('products_title', $brand) ?: 'PRODUCTS'); ?></h2>
      <ul class="products__list">
        <?php while (have_posts()) : the_post(); ?>
          <?php
          $images    = proximo_get_images('post', get_the_ID(), 'product_images');
          $is_slider = count($images) > 1; // 1枚だけの時は、サムネイル・ドットを出さない
          ?>
          <li class="products__item fade-up js-fade-up">
            <div class="products__media<?php echo $is_slider ? ' js-product-slider' : ''; ?>">
              <?php if ($images) : ?>
                <div class="products__slider swiper js-product-main">
                  <div class="swiper-wrapper">
                    <?php foreach ($images as $image) {
                        proximo_image($image, 'products__img swiper-slide', ['alt' => get_the_title()]);
                    } ?>
                  </div>
                </div>
              <?php else : ?>
                <?php proximo_image(0, 'products__img', ['alt' => get_the_title(), 'placeholder' => true]); ?>
              <?php endif; ?>
              <?php if ($is_slider) : ?>
                <div class="products__thumbs swiper js-product-thumbs">
                  <div class="swiper-wrapper">
                    <?php foreach ($images as $i => $image) : ?>
                      <button class="products__thumb swiper-slide js-product-thumb" type="button" aria-label="<?php echo $i + 1; ?>枚目の画像を表示">
                        <?php proximo_image($image, 'products__thumb-img', ['decorative' => true], 'product-thumb'); ?>
                      </button>
                    <?php endforeach; ?>
                  </div>
                </div>
                <div class="products__pagination js-product-pagination"></div>
              <?php endif; ?>
            </div>
            <div class="products__body">
              <h3 class="products__name"><?php the_title(); ?></h3>
              <p class="products__text"><?php proximo_text(get_field('product_text')); ?></p>
            </div>
          </li>
        <?php endwhile; ?>
      </ul>
    </section>
  <?php endif; ?>

  <?php proximo_gallery('term', $brand->term_id, 'brand-gallery', $brand->slug); ?>
</main>

<?php get_footer();
