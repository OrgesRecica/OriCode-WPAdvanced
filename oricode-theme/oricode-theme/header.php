<?php
if (!defined('ABSPATH')) exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link" href="#main-content"><?php _e('Skip to content','oricode-theme'); ?></a>
<header class="site-header" role="banner">
  <div class="container" style="display:flex;align-items:center;gap:20px">
    <div class="site-branding">
      <?php if (function_exists('the_custom_logo') && has_custom_logo()) {
        the_custom_logo();
      } else { ?>
        <div class="site-logo"><a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/logo.jpg'); ?>" alt="<?php bloginfo('name'); ?>"></a></div>
      <?php } ?>
      <div class="site-title">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
      </div>
    </div>
    <nav class="site-nav" role="navigation" aria-label="<?php _e('Main menu','oricode-theme'); ?>">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'menu')); ?>
    </nav>
    <button class="mobile-toggle" aria-controls="primary-menu" aria-expanded="false">☰</button>
  </div>
</header>
<main id="main-content" role="main">
