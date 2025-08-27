<?php

$args = array('post_type'=>'portfolio','posts_per_page'=>4);
$loop = new WP_Query($args);
if ($loop->have_posts()) {
  echo '<section class="container" style="padding:36px 0"><h2>'.__('Portfolio','orge-theme').'</h2><div class="grid-3">';
  while ($loop->have_posts()) { $loop->the_post(); ?>
    <div class="card">
      <?php if (has_post_thumbnail()) { the_post_thumbnail('medium'); } ?>
      <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
      <p class="small-muted"><?php the_excerpt(); ?></p>
    </div>
  <?php }
  echo '</div></section>';
}
wp_reset_postdata();
