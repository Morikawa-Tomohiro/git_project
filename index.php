<?php get_header(); ?>
<!-- HERO -->
<section class="fv">

  <?php
    $args = array(
     'post_type' => 'news',
     ' order' => 'DESC',
     'posts_per_page' => 4
   );
   $my_query = new WP_Query($args);
   if($my_query->have_posts()):
  ?>
<div class="fv__news">
  <div class="fv__news--heading">お知らせ</div>
  <ul class="news__list">
    <?php while ($my_query->have_posts()) : $my_query->the_post();?>    
    <li class="news__item">
      <div class="news__date"><?php echo get_field('new_date'); ?></div>
      <div class="news__title">
        <a href="<?php the_permalink(); ?>" class="news__link"><?php echo the_title(); ?></a>
      </div>  
    </li>
    <?php endwhile;?>
</ul>
</div>
<?php endif; ?>

<a href="<?php echo get_post_type_archive_link('blog'); ?>">ブログ一覧</a>
</section>
<?php get_footer(); ?>

</body>
</html>