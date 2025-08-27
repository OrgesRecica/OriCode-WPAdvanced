Orge Theme - README
===================

Installation
1. Unzip orge-theme.zip into wp-content/themes/ or upload via Appearance > Themes > Add New > Upload Theme.
2. Activate the theme.
3. Import demo content: Tools > Import > WordPress and upload the included inc/demo-data.xml file.
4. Set homepage: Settings > Reading > Your homepage displays: 'A static page' -> choose 'Home' (imported).
5. Set menus: Appearance > Menus and assign to 'Primary' location.
6. Customize: Appearance > Customize to change the hero background, heading, logo and colors.
7. Contact submissions are saved as a private post type 'Contact Submission'.

Notes
- All demo images are inside assets/images/ (SVG placeholders). They are royalty-free placeholders; replace with your images if desired.
- The contact form posts a private CPT and sends an email to admin email. It uses nonce checks and sanitization.
- For one-click demo import, use the One Click Demo Import plugin, or use WP Tools > Import > WordPress to upload inc/demo-data.xml.
- This theme includes basic CPTs (portfolio, testimonials) and template parts for hero + portfolio preview.

Support
This generated theme is intended as a starter and demo. Review PHP files, sanitize further if adding untrusted uploads, and test on a staging environment before production.
