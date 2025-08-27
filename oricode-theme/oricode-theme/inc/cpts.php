<?php
if (!defined('ABSPATH')) exit;


function orge_register_cpts() {

    $labels = array('name' => 'Portfolio','singular_name'=>'Portfolio Item');
    $args = array(
        'labels'=>$labels,'public'=>true,'has_archive'=>true,'show_in_rest'=>true,
        'supports'=>array('title','editor','thumbnail','excerpt'),
        'menu_icon'=>'dashicons-portfolio'
    );
    register_post_type('portfolio',$args);

    
    $tlabels = array('name' => 'Testimonials','singular_name'=>'Testimonial');
    $targs = array(
        'labels'=>$tlabels,'public'=>false,'show_ui'=>true,'has_archive'=>false,'supports'=>array('title','editor','thumbnail'),
        'menu_icon'=>'dashicons-testimonial'
    );
    register_post_type('testimonials',$targs);

  
    $clabels = array('name'=>'Contact Submissions','singular_name'=>'Contact Submission');
    $cargs = array('labels'=>$clabels,'public'=>false,'show_ui'=>true,'supports'=>array('title','editor'),'menu_icon'=>'dashicons-email');
    register_post_type('contact_submission',$cargs);
}
add_action('init','orge_register_cpts');
