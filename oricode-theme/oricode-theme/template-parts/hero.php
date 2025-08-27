<?php
$hero_bg = get_theme_mod(
    'oricode_hero_bg',
    get_template_directory_uri() . '/assets/images/hero-section.jpg'
);
$hero_heading = get_theme_mod('oricode_hero_heading', __('ORICODE LLC','oricode-theme'));
?>
<section class="hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>'); background-size: cover; background-position: center;">
  <div class="overlay" aria-hidden="true"></div>
  <div class="container hero-content">
    <h1><?php echo wp_kses_post($hero_heading); ?></h1>
    <p class="hero-subtext">
      We build custom software, web applications, and mobile apps that drive your business forward. From concept to deployment, we're your trusted development partner. Specializing in modern web development, mobile apps, and enterprise software. We turn complex challenges into elegant, scalable solutions.
    </p>
    <p class="small-muted"><?php _e('We build high-quality, accessible WordPress themes.','oricode-theme'); ?></p>
    <p>
      <a class="cta-button" href="<?php echo esc_url(home_url('/contact')); ?>">
        <?php _e('Get in touch','oricode-theme'); ?>
      </a>
    </p>
  </div>
</section>
