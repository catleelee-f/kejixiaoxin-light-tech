<?php
/**
 * Theme functions for Kejixiaoxin Light Tech.
 *
 * @package Kejixiaoxin_Light_Tech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc-fallback-menu.php';

function kx_light_tech_setup() {
	load_theme_textdomain( 'kejixiaoxin-light-tech', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 96,
		'width'       => 96,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'kejixiaoxin-light-tech' ),
	) );
}
add_action( 'after_setup_theme', 'kx_light_tech_setup' );

function kx_light_tech_enqueue_assets() {
	wp_enqueue_style(
		'kx-light-tech-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'kx_light_tech_enqueue_assets' );

function kx_light_tech_excerpt( $length = 72 ) {
	$excerpt = get_the_excerpt();

	if ( '' === trim( $excerpt ) ) {
		$excerpt = wp_strip_all_tags( get_the_content() );
	}

	return wp_trim_words( $excerpt, $length, '...' );
}

function kx_light_tech_first_category_name() {
	$categories = get_the_category();

	if ( ! empty( $categories ) ) {
		return $categories[0]->name;
	}

	return __( '科技观察', 'kejixiaoxin-light-tech' );
}
