<?php get_header(); ?>
<div class="container" style="padding:24px 0">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="card">
      <h1><?php the_title(); ?></h1>
      <div><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
