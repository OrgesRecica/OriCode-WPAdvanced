<?php get_header(); ?>
<div class="container" style="padding:24px 0">
  <h1><?php post_type_archive_title(); ?></h1>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="card">
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p class="small-muted"><?php the_excerpt(); ?></p>
    </article>
  <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
