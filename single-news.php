<?php get_header(); ?>

<main>
  <?php if(have_posts()): while(have_posts()): the_post(); ?>
  <div class="inner">
      <article>
        <h2 class="page__title"><?php the_title(); ?></h2>
        <div><?php echo get_the_date('Y.m.d'); ?></div>
        <div><?php the_content(); ?></div>
      </article>
  </div>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>