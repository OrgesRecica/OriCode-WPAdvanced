<?php
/**
 * Simple demo import helper (manual): put the WXR file at /inc/demo-data.xml
 * This file provides guidance and an example hook. For robust imports, use One Click Demo Import plugin.
 */
if (!defined('ABSPATH')) exit;

function orge_demo_import_instructions() {
    add_action('admin_notices', function() {
        echo '<div class="notice notice-info"><p>'.__('To import demo content, go to Tools > Import and use the WordPress importer to upload /wp-content/themes/orge-theme/inc/demo-data.xml','orge-theme').'</p></div>';
    });
}
add_action('admin_init','orge_demo_import_instructions');
