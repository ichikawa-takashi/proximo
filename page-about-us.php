<?php
get_header();

$rows = proximo_get_company_rows(get_queried_object_id());
?>

<main>
  <section class="about-hero" <?php proximo_bg_style(get_field('hero_image_pc'), get_field('hero_image_sp')); ?>>
    <h1 class="about-hero__title fade-up js-fade-up"><?php the_title(); ?></h1>
    <p class="about-hero__lead fade-up js-fade-up"><?php proximo_text(get_field('hero_lead')); ?></p>
    <p class="about-hero__text fade-up js-fade-up"><?php proximo_text(get_field('hero_text')); ?></p>
  </section>

  <section class="message" <?php proximo_bg_style(get_field('message_image_pc'), get_field('message_image_sp')); ?>>
    <h2 class="message__title fade-up js-fade-up"><?php proximo_text(get_field('message_title')); ?></h2>
    <p class="message__text fade-up js-fade-up"><?php proximo_text(get_field('message_text')); ?></p>
  </section>

  <?php if ($rows) : ?>
    <section class="company">
      <h2 class="company__title fade-up js-fade-up"><?php proximo_text(get_field('company_title')); ?></h2>
      <dl class="company__list fade-up js-fade-up">
        <?php foreach ($rows as $i => $row) : ?>
          <div class="company__row">
            <dt class="company__term"><?php proximo_text($row['term']); ?></dt>
            <dd class="company__desc<?php echo $i === count($rows) - 1 ? ' company__desc--name' : ''; ?>"><?php proximo_text($row['desc']); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
    </section>
  <?php endif; ?>
</main>

<?php get_footer();
