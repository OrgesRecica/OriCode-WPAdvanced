<?php
if (!defined('ABSPATH')) exit;

function orge_customize_register($wp_customizer) {
    // Colors section
    $wp_customizer->add_section('orge_colors', array('title'=>__('Colors','orge-theme'),'priority'=>30));
    $wp_customizer->add_setting('orge_accent', array('default'=>'#0066cc','sanitize_callback'=>'sanitize_hex_color'));
    $wp_customizer->add_control(new WP_Customize_Color_Control($wp_customizer,'orge_accent',array('label'=>__('Accent color','orge-theme'),'section'=>'orge_colors','settings'=>'orge_accent')));

    // Hero settings
    $wp_customizer->add_section('orge_hero', array('title'=>__('Hero','orge-theme'),'priority'=>20));
    $wp_customizer->add_setting('orge_hero_bg', array('sanitize_callback'=>'esc_url_raw'));
    $wp_customizer->add_control(new WP_Customize_Image_Control($wp_customizer,'orge_hero_bg',array('label'=>__('Hero background','orge-theme'),'section'=>'orge_hero','settings'=>'orge_hero_bg')));
    $wp_customizer->add_setting('orge_hero_heading', array('default'=>__('Welcome to our site','orge-theme'),'sanitize_callback'=>'sanitize_text_field'));
    $wp_customizer->add_control('orge_hero_heading', array('label'=>__('Hero heading','orge-theme'),'section'=>'orge_hero','type'=>'text'));

    // Contact email
    $wp_customizer->add_setting('orge_contact_email', array('sanitize_callback'=>'sanitize_email'));
    $wp_customizer->add_control('orge_contact_email', array('label'=>__('Contact recipient email','orge-theme'),'section'=>'title_tagline','type'=>'email'));

    // Social links (simple)
    $wp_customizer->add_section('orge_social', array('title'=>__('Social links','orge-theme'),'priority'=>40));
    $wp_customizer->add_setting('orge_twitter', array('sanitize_callback'=>'esc_url_raw'));
    $wp_customizer->add_control('orge_twitter', array('label'=>__('Twitter URL','orge-theme'),'section'=>'orge_social','type'=>'url'));
}
add_action('customize_register','orge_customize_register');
