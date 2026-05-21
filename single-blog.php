<?php get_header(); ?>

<main>
  <?php if(have_posts()): while(have_posts()): the_post(); ?>
  <article>
    <h1><?php the_title(); ?></h1>
    <div><?php the_terms(get_the_ID(), 'blog_category'); ?></div>
    <div><?php echo get_the_date('Y.m.d'); ?></div>
    <div><?php the_content(); ?></div>
  </article>
  
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>