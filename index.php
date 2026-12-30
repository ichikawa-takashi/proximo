<?php
// 専用テンプレートがないページ（プライバシーポリシー等）の表示用。WordPressのテーマに必須のファイル
get_header(); ?>

<main>
  <?php while (have_posts()) : the_post(); ?>
    <article class="default">
      <h1 class="default__title"><?php the_title(); ?></h1>
      <div class="default__content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; ?>
  <?php if (is_404()) : ?>
    <article class="default">
      <h1 class="default__title">ページが見つかりませんでした</h1>
      <div class="default__content"><a href="<?php echo esc_url(home_url('/')); ?>">TOPページへ戻る</a></div>
    </article>
  <?php endif; ?>
</main>

<?php get_footer();
