<?php
/* Template Name: Contact */
get_header(); ?>
<div class="container" style="padding:36px 0">
  <h1><?php _e('Contact us','orge-theme'); ?></h1>
  <form class="orge-contact-form card" method="post" action="#">
    <p><label><?php _e('Name','orge-theme'); ?><br><input type="text" name="name" required></label></p>
    <p><label><?php _e('Email','orge-theme'); ?><br><input type="email" name="email" required></label></p>
    <p><label><?php _e('Message','orge-theme'); ?><br><textarea name="message" rows="6" required></textarea></label></p>
    <p><button type="submit" class="cta-button"><?php _e('Send','orge-theme'); ?></button></p>
    <p class="form-result" role="status" aria-live="polite"></p>
  </form>

  <hr>
  <h3><?php _e('Contact form 7 compatibility','orge-theme'); ?></h3>
  <p class="small-muted"><?php _e('This theme provides the "orge_contact_submitted" action hook for integration with Contact Form 7 or other plugins.','orge-theme'); ?></p>
</div>
<?php get_footer(); ?>
