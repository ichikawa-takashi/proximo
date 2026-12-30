  <footer class="footer">
    <a class="footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
      <img src="<?php echo esc_url(get_theme_file_uri('img/logo.svg')); ?>" alt="PROXIMO" width="200" height="38">
    </a>
    <div class="footer__body">
      <nav class="footer__nav" aria-label="フッターメニュー">
        <?php proximo_nav('footer', 'footer'); ?>
      </nav>
      <div class="footer__sub">
        <?php proximo_nav('footer_sub', 'footer', 'footer__policy'); ?>
        <small class="footer__copy">© 2026<span class="footer__copy-name">Proximo Spirits Japan.</span></small>
      </div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>

</html>
