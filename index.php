<?php get_header(); ?>
<?php get_template_part('partials/nav/nav','nav'); ?>
<?php get_template_part('partials/index/hero-header','hero-header'); ?>
<?php get_template_part('partials/index/trip-facts','trip-facts'); ?>
<?php get_template_part('partials/index/course-slider','course-slider'); ?>
<?php get_template_part('partials/index/post','post'); ?>
<?php get_template_part('partials/index/post-tech','post-tech'); ?>
<?php get_template_part('partials/index/vip','vip'); ?>
<?php get_template_part('partials/index/feedback','feedback'); ?>
<?php get_template_part('partials/index/newsletter','newsletter'); ?>
<?php get_footer(); ?>
=======
<?php
/**
 * Front to the WordPress application. This file doesn't do anything, but loads
 * wp-blog-header.php which does and tells WordPress to load the theme.
 *
 * @package WordPress
 */

/**
 * Tells WordPress to load the WordPress theme and output it.
 *
 * @var bool
 */
define( 'WP_USE_THEMES', true );

/** Loads the WordPress Environment and Template */
require __DIR__ . '/wp-blog-header.php';