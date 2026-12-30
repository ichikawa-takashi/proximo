<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script>
    // アニメーションする要素を最初の描画から隠しておく（ちらつき防止）。JSが動かなかった時は表示に戻す
    if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      document.documentElement.classList.add("is-anim");
      window.addEventListener("load", function () {
        if (!window.isFadeReady || document.querySelector(".js-stack:not(.is-ready)")) {
          document.documentElement.classList.remove("is-anim");
        }
      });
    }
  </script>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <?php $logo_tag = is_front_page() ? 'h1' : 'div'; ?>
  <header class="header">
    <<?php echo $logo_tag; ?> class="header__logo">
      <a class="header__logo-link" href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url(get_theme_file_uri('img/logo.svg')); ?>" alt="PROXIMO" width="200" height="38">
      </a>
    </<?php echo $logo_tag; ?>>
    <nav class="header__nav" aria-label="メインメニュー">
      <?php proximo_nav('header', 'header'); ?>
    </nav>
    <button class="header__hamburger js-hamburger" type="button" aria-label="メニュー" aria-expanded="false" aria-controls="drawer">
      <span class="header__hamburger-line"></span>
      <span class="header__hamburger-line"></span>
    </button>
  </header>

  <div class="drawer js-drawer" id="drawer">
    <nav class="drawer__nav" aria-label="スマートフォンメニュー">
      <?php proximo_nav('drawer', 'drawer'); ?>
    </nav>
  </div>
