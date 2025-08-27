<?php get_header(); ?>
<?php

get_template_part('template-parts/hero');
?>

<section class="container" style="padding:36px 0">
  <h2><?php _e('Our Features','oricode-theme'); ?></h2>
  <div class="grid-3">
    <div class="card">
      <h4><?php _e('Fast Performance','oricode-theme'); ?></h4>
      <p class="small-muted"><?php _e('Optimized for speed and reliability, ensuring your site loads quickly every time.','oricode-theme'); ?></p>
      <a href="#" class="cta-button"><?php _e('Learn More','oricode-theme'); ?></a>
    </div>
    <div class="card">
      <h4><?php _e('Accessibility','oricode-theme'); ?></h4>
      <p class="small-muted"><?php _e('Built with accessibility in mind so everyone can use your site.','oricode-theme'); ?></p>
      <a href="#" class="cta-button"><?php _e('Learn More','oricode-theme'); ?></a>
    </div>
    <div class="card">
      <h4><?php _e('Easy Customization','oricode-theme'); ?></h4>
      <p class="small-muted"><?php _e('Flexible options and customizer support for easy branding and layout changes.','oricode-theme'); ?></p>
      <a href="#" class="cta-button"><?php _e('Learn More','oricode-theme'); ?></a>
    </div>
  </div>
</section>

<section class="container" style="padding:36px 0">
  <h2><?php _e('Services','oricode-theme'); ?></h2>
  <div class="grid-3">
    <div class="card">
      <h4><?php _e('Design','oricode-theme'); ?></h4>
      <p class="small-muted"><?php _e('Beautiful UI and UX work.','oricode-theme'); ?></p>
      <a href="#" class="cta-button"><?php _e('See Portfolio','oricode-theme'); ?></a>
    </div>
    <div class="card">
      <h4><?php _e('Development','oricode-theme'); ?></h4>
      <p class="small-muted"><?php _e('Robust and secure WordPress development.','oricode-theme'); ?></p>
      <a href="#" class="cta-button"><?php _e('See Portfolio','oricode-theme'); ?></a>
    </div>
    <div class="card">
      <h4><?php _e('Support','oricode-theme'); ?></h4>
      <p class="small-muted"><?php _e('Maintenance and hosting recommendations.','oricode-theme'); ?></p>
      <a href="#" class="cta-button"><?php _e('See Portfolio','oricode-theme'); ?></a>
    </div>
  </div>
</section>

<?php get_template_part('template-parts/portfolio'); ?>

<section class="container" style="padding:36px 0">
  <h2><?php _e('Testimonials','oricode-theme'); ?></h2>
  <div class="grid-3">
    <div class="card testimonial">
      <p>"Oricode delivered our project on time and exceeded expectations. Highly recommended!"</p>
      <p class="small-muted">– Blerton Krasniqi</p>
      <a href="#" class="cta-button"><?php _e('Read Story','oricode-theme'); ?></a>
    </div>
    <div class="card testimonial">
      <p>"The team was responsive and professional. Our new site looks amazing!"</p>
      <p class="small-muted">– Arlind Osmani</p>
      <a href="#" class="cta-button"><?php _e('Read Story','oricode-theme'); ?></a>
    </div>
    <div class="card testimonial">
      <p>"Great communication and top-notch development skills. Will hire again."</p>
      <p class="small-muted">– Doart Abazi, Geti Gashi</p>
      <a href="#" class="cta-button"><?php _e('Read Story','oricode-theme'); ?></a>
    </div>
  </div>
</section>



<section class="container" style="padding:36px 0">
  <h2><?php _e('Latest posts','oricode-theme'); ?></h2>
  <div class="grid-3">
  <?php
  if (have_posts()) :
    while (have_posts()) : the_post(); ?>
      <article class="card"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="small-muted"><?php the_excerpt(); ?></p></article>
    <?php endwhile;
  else:
    echo '<p>'.__('No posts yet','oricode-theme').'</p>';
  endif; ?>
  </div>
</section>


<?php
$hero_bg = get_theme_mod(
    'oricode_hero_bg',
    get_template_directory_uri() . '/assets/images/slider3.jpg'
);
?>
<section class="hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>'); background-size: cover; background-position: center; min-height: 400px; color: #fff; display: flex; align-items: center; position: relative;">
  <div class="overlay" aria-hidden="true" style="position:absolute;inset:0;background:linear-gradient(180deg, rgba(0,0,0,0.35), rgba(0,0,0,0.5));"></div>
  <div class="container hero-content" style="position:relative;z-index:2;max-width:720px;">
    <h2><?php _e('Ready to start your next project?','oricode-theme'); ?></h2>
    <p class="hero-subtext">
      Let Oricode help you build something amazing. Get in touch for a free consultation and see how we can turn your ideas into reality.
    </p>
    <p>
      <a class="cta-button" href="#contact-form">
        <?php _e('Contact Us','oricode-theme'); ?>
      </a>
    </p>
  </div>
</section>

<section class="container" style="padding:36px 0;">
  <h2 style="text-align:center;"><?php _e('Our Work in Pictures','oricode-theme'); ?></h2>
  <div class="slider">
    <div class="slides">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider1.jpg" alt="Project 1">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider2.jpg" alt="Project 2">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider3.jpg" alt="Project 3">
    </div>
    <button class="slider-btn prev" aria-label="Previous">&#10094;</button>
    <button class="slider-btn next" aria-label="Next">&#10095;</button>
  </div>
</section>


<section class="container" style="padding:48px 0;">
  <h2 style="text-align:center;"><?php _e('Meet Our Team','oricode-theme'); ?></h2>
  <div class="grid-3">
    <div class="card team-card">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/team1.png" alt="Team Member 1" class="team-photo">
      <h4>Orges Reçica</h4>
      <p class="small-muted">Lead Developer</p>
      <p>Expert in full-stack development and cloud solutions.</p>
      <a href="#" class="cta-button"><?php _e('View Profile','oricode-theme'); ?></a>
    </div>
    <div class="card team-card">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/team2.png" alt="Team Member 2" class="team-photo">
      <h4>Germanium Morina</h4>
      <p class="small-muted">UI/UX Designer</p>
      <p>Passionate about creating beautiful and accessible interfaces.</p>
      <a href="#" class="cta-button"><?php _e('View Profile','oricode-theme'); ?></a>
    </div>
    <div class="card team-card">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/team3.png" alt="Team Member 3" class="team-photo">
      <h4>Ilaz Gashi</h4>
      <p class="small-muted">Project Manager</p>
      <p>Ensures every project is delivered on time and exceeds expectations.</p>
      <a href="#" class="cta-button"><?php _e('View Profile','oricode-theme'); ?></a>
    </div>
  </div>
</section>


<section class="container" style="padding:48px 0;">
  <h2 style="text-align:center;"><?php _e('Our Process','oricode-theme'); ?></h2>
  <div class="grid-4">
    <div class="card process-card">
      <span class="process-step">1</span>
      <h4><?php _e('Discovery','oricode-theme'); ?></h4>
      <p>We listen to your needs and define clear project goals.</p>
    </div>
    <div class="card process-card">
      <span class="process-step">2</span>
      <h4><?php _e('Design','oricode-theme'); ?></h4>
      <p>Our designers craft beautiful, user-friendly interfaces.</p>
    </div>
    <div class="card process-card">
      <span class="process-step">3</span>
      <h4><?php _e('Development','oricode-theme'); ?></h4>
      <p>We build robust, scalable solutions using modern technologies.</p>
    </div>
    <div class="card process-card">
      <span class="process-step">4</span>
      <h4><?php _e('Launch','oricode-theme'); ?></h4>
      <p>We deploy, test, and support your product for long-term success.</p>
    </div>
  </div>
</section>

<section class="container" style="padding:48px 0; max-width:800px;">
  <h2 style="text-align:center;"><?php _e('Frequently Asked Questions','oricode-theme'); ?></h2>
  <div class="faq-list">
    <div class="faq-item">
      <h4><?php _e('How long does a typical project take?','oricode-theme'); ?></h4>
      <p>Most projects are completed within 4-8 weeks, depending on complexity and requirements.</p>
    </div>
    <div class="faq-item">
      <h4><?php _e('Do you offer ongoing support?','oricode-theme'); ?></h4>
      <p>Yes, we provide maintenance and support packages tailored to your needs.</p>
    </div>
    <div class="faq-item">
      <h4><?php _e('Can you help with branding and design?','oricode-theme'); ?></h4>
      <p>Absolutely! Our team includes experienced designers who can help with branding, logos, and UI/UX.</p>
    </div>
    <div class="faq-item">
      <h4><?php _e('What technologies do you use?','oricode-theme'); ?></h4>
      <p>We use WordPress, React, Node.js, PHP, and other modern web technologies.</p>
    </div>
  </div>
</section>


<section id="contact-form" class="container" style="padding:48px 0; max-width:600px;">
  <h2><?php _e('Contact Us','oricode-theme'); ?></h2>
  <form method="post" action="">
    <div class="form-group">
      <label for="name"><?php _e('Name','oricode-theme'); ?></label>
      <input type="text" id="name" name="name" required>
    </div>
    <div class="form-group">
      <label for="email"><?php _e('Email','oricode-theme'); ?></label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="phone"><?php _e('Phone Number','oricode-theme'); ?></label>
      <input type="tel" id="phone" name="phone">
    </div>
    <div class="form-group">
      <label for="message"><?php _e('Message','oricode-theme'); ?></label>
      <textarea id="message" name="message" rows="5" required></textarea>
    </div>
    <button type="submit" class="cta-button"><?php _e('Submit','oricode-theme'); ?></button>
  </form>
</section>

<?php get_footer(); ?>
