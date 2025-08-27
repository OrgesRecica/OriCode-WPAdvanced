</main>
<footer class="site-footer" role="contentinfo">
  <div class="container footer-grid">
    <div class="footer-col about">
      <h4>About Oricode</h4>
      <p class="small-muted"><?php bloginfo('description'); ?></p>
      <div class="footer-social">
        <a href="#" aria-label="Twitter"><svg width="24" height="24" fill="currentColor"><use xlink:href="#icon-twitter"/></svg></a>
        <a href="#" aria-label="Facebook"><svg width="24" height="24" fill="currentColor"><use xlink:href="#icon-facebook"/></svg></a>
        <a href="#" aria-label="LinkedIn"><svg width="24" height="24" fill="currentColor"><use xlink:href="#icon-linkedin"/></svg></a>
        <a href="#" aria-label="Instagram"><svg width="24" height="24" fill="currentColor"><use xlink:href="#icon-instagram"/></svg></a>
      </div>
    </div>
    <div class="footer-col links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/services')); ?>">Services</a></li>
        <li><a href="<?php echo esc_url(home_url('/portfolio')); ?>">Portfolio</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col contact">
      <h4>Contact</h4>
      <p><strong>Email:</strong> <?php echo esc_html(get_theme_mod('oricode_contact_email', get_option('admin_email'))); ?></p>
      <p><strong>Phone:</strong> +1 234 567 890</p>
      <p><strong>Address:</strong> 123 Main St, City, Country</p>
    </div>
    <div class="footer-col newsletter">
      <h4>Newsletter</h4>
      <form class="footer-newsletter">
        <input type="email" placeholder="Your email" required>
        <button type="submit">Subscribe</button>
      </form>
      <p class="small-muted">Get updates and offers directly in your inbox.</p>
    </div>
  </div>
  <hr class="footer-divider">
  <div class="container" style="text-align:center;padding-top:24px;">
    <small>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</small>
  </div>
  <svg style="display:none;">
    <symbol id="icon-twitter" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.59-2.47.7a4.3 4.3 0 0 0 1.88-2.37 8.59 8.59 0 0 1-2.72 1.04A4.28 4.28 0 0 0 16.11 4c-2.37 0-4.29 1.92-4.29 4.29 0 .34.04.67.11.99A12.13 12.13 0 0 1 3.15 5.1a4.29 4.29 0 0 0 1.33 5.72c-.7-.02-1.36-.21-1.94-.53v.05c0 2.01 1.43 3.68 3.33 4.06-.35.1-.72.15-1.1.15-.27 0-.53-.03-.78-.07.53 1.65 2.07 2.85 3.89 2.88A8.6 8.6 0 0 1 2 19.54a12.13 12.13 0 0 0 6.56 1.92c7.88 0 12.2-6.53 12.2-12.2 0-.19-.01-.38-.02-.57A8.72 8.72 0 0 0 24 5.1a8.59 8.59 0 0 1-2.54.7z"/></symbol>
    <symbol id="icon-facebook" viewBox="0 0 24 24"><path d="M22.68 0H1.32C.59 0 0 .59 0 1.32v21.36C0 23.41.59 24 1.32 24h11.49v-9.29H9.69v-3.62h3.12V8.41c0-3.1 1.89-4.79 4.65-4.79 1.32 0 2.45.1 2.78.14v3.22h-1.91c-1.5 0-1.79.71-1.79 1.75v2.29h3.59l-.47 3.62h-3.12V24h6.1c.73 0 1.32-.59 1.32-1.32V1.32C24 .59 23.41 0 22.68 0z"/></symbol>
    <symbol id="icon-linkedin" viewBox="0 0 24 24"><path d="M22.23 0h-20.46C.99 0 0 .99 0 2.23v19.54C0 23.01.99 24 2.23 24h20.54C23.01 24 24 23.01 24 21.77V2.23C24 .99 23.01 0 22.23 0zM7.09 20.45H3.54V9h3.55v11.45zm-1.77-13.14c-1.14 0-2.06-.93-2.06-2.08 0-1.15.92-2.08 2.06-2.08 1.14 0 2.06.93 2.06 2.08 0 1.15-.92 2.08-2.06 2.08zm15.18 13.14h-3.55v-5.64c0-1.35-.03-3.09-1.88-3.09-1.89 0-2.18 1.77-2.18 3.59v5.14h-3.55V9h3.41v1.55h.05c.48-.91 1.65-1.87 3.4-1.87 3.64 0 4.32 2.39 4.32 5.5v5.27z"/></symbol>
    <symbol id="icon-instagram" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3.2"/><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9A5.5 5.5 0 0 1 16.5 22h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm0-2A7.5 7.5 0 0 0 0 7.5v9A7.5 7.5 0 0 0 7.5 24h9A7.5 7.5 0 0 0 24 16.5v-9A7.5 7.5 0 0 0 16.5 0h-9z"/><circle cx="17.5" cy="6.5" r="1.5"/></symbol>
  </svg>
</footer>
<?php wp_footer(); ?>
</body>
</html>
