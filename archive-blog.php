<?php get_header(); ?>

<main>
  <h1>ブログ一覧</h1>
  
  <?php if(have_posts()): while(have_posts()): the_post(); ?>
  
  <article>
    <?php 
$img = get_field('blog_img');
if($img): ?>
  <a href="<?php the_permalink(); ?>" class="blog-thumbnail">
    <img src="<?php echo esc_url($img); ?>" alt="">
  </a>
<?php endif; ?>
    <a href="<?php the_permalink(); ?>">
      <h2><?php the_title(); ?></h2>
    </a>
    <div><?php echo get_the_date('Y.m.d'); ?></div>
  </article>
  
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
