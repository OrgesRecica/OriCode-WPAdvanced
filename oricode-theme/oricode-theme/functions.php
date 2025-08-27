<?php

if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/inc/cpts.php';
require_once get_template_directory() . '/inc/customizer.php';

function orge_setup() {
    load_theme_textdomain('orge-theme', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form','gallery','caption'));
    add_theme_support('automatic-feed-links');
    register_nav_menus(array(
        'primary' => __('Primary Menu','orge-theme'),
        'footer' => __('Footer Menu','orge-theme'),
    ));
    add_theme_support('editor-styles');
    add_editor_style('assets/css/main.css');
}
add_action('after_setup_theme', 'orge_setup');


function orge_enqueue_assets() {
    wp_enqueue_style('orge-main', get_template_directory_uri() . '/assets/css/main.css', array(), filemtime(get_template_directory() . '/assets/css/main.css'));
    wp_enqueue_script('orge-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), filemtime(get_template_directory() . '/assets/js/main.js'), true);

    wp_localize_script('orge-main', 'orgeData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('orge-nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'orge_enqueue_assets');


function orge_handle_contact() {
    check_ajax_referer('orge-nonce', 'nonce');
    $name = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '';
    if (empty($email) || !is_email($email)) {
        wp_send_json_error(array('message' => __('Please provide a valid email','orge-theme')));
    }

    
    $post_id = wp_insert_post(array(
        'post_type' => 'contact_submission',
        'post_title' => wp_trim_words($name . ' - ' . $email, 6),
        'post_content' => $message,
        'post_status' => 'private'
    ));

    if ($post_id) {
        
        $admin_email = get_option('admin_email');
        $subject = '[Contact] ' . __('New submission','orge-theme');
        $body = "Name: " . $name . "\nEmail: " . $email . "\n\nMessage:\n" . $message;
        wp_mail($admin_email, $subject, $body);
        do_action('orge_contact_submitted', $post_id, $_POST);
        wp_send_json_success(array('message' => __('Thanks — your message has been sent.','orge-theme')));
    } else {
        wp_send_json_error(array('message'=>__('Failed to save submission.','orge-theme')));
    }
}
add_action('wp_ajax_nopriv_orge_contact', 'orge_handle_contact');
add_action('wp_ajax_orge_contact', 'orge_handle_contact');


function orge_asset($path) {
    return get_template_directory_uri() . '/assets/' . ltrim($path, '/');
}


function orge_mime_svg($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'orge_mime_svg');

function oricode_enqueue_styles() {
    wp_enqueue_style('oricode-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'oricode_enqueue_styles');
