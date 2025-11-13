<?php

include_once '_inc/theme-setup/theme_setup.php';
include '_inc/admin/vip-post-type.php';
include '_inc/admin/taxonomy-post-type.php';
include 'shortcode/article-shortcode.php';
include '_inc/admin/menus.php';
define('WL_PLUGIN_DIR',plugin_dir_path(__FILE__));
const WL_PLUGIN_INC = WL_PLUGIN_DIR.'_inc/';
add_theme_support('post-thumbnails');

if (is_admin()){
    include WL_PLUGIN_INC.'admin/widgets.php';
}

function remove_img_attr($html){
    return preg_replace('/(width|height)="\d+"\s/',replacement: "",subject: $html);
}
add_filter('post_thumbnail_html','remove_img_attr');

// logo site
function devtheme_setup() {
    add_theme_support('custom-logo');

    // define logo size
    add_image_size('theme-logo', 120, 40, true);
}
add_action('after_setup_theme', 'devtheme_setup');

// Determine the size of the logo
function custom_logo_size( $html ) {
    $custom_logo_id = get_theme_mod('custom_logo');

    $image = wp_get_attachment_image(
        $custom_logo_id,
        'theme-logo',
        false,
        array(
            'class' => 'custom-logo',
            'alt'   => get_bloginfo('name'),
            'loading' => 'lazy',
        )
    );

    return $image;
}
add_filter('get_custom_logo', 'custom_logo_size');
