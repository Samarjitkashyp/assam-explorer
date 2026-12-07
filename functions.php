<?php
/**
 * Assam Explorer theme functions and definitions.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASSAM_EXPLORER_VERSION', '4.9.0' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function assam_explorer_setup() {
	load_theme_textdomain( 'assam-explorer', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary'             => esc_html__( 'Primary Menu', 'assam-explorer' ),
			'footer_quick_links'  => esc_html__( 'Footer Quick Links', 'assam-explorer' ),
			'footer_destinations' => esc_html__( 'Footer Top Destinations', 'assam-explorer' ),
		)
	);
}
add_action( 'after_setup_theme', 'assam_explorer_setup' );

/**
 * Enqueue Google Fonts, theme stylesheets, and scripts.
 */
function assam_explorer_scripts() {
	wp_enqueue_style(
		'assam-explorer-fonts',
		'https://fonts.googleapis.com/css2?family=Arimo:wght@400;600;700&family=Roboto+Condensed:wght@400;700&family=Roboto+Slab:wght@400;600;700&family=Roboto:wght@400;500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'assam-explorer-style',
		get_stylesheet_uri(),
		array( 'assam-explorer-fonts' ),
		ASSAM_EXPLORER_VERSION
	);

	wp_enqueue_style(
		'assam-explorer-header-footer',
		get_template_directory_uri() . '/assets/css/header-footer.css',
		array( 'assam-explorer-style' ),
		ASSAM_EXPLORER_VERSION
	);

	wp_enqueue_style(
		'assam-explorer-homepage',
		get_template_directory_uri() . '/assets/css/homepage.css',
		array( 'assam-explorer-style' ),
		ASSAM_EXPLORER_VERSION
	);

	if ( is_page( 'about-us' ) || is_page_template( 'page-about-us.php' ) ) {
		wp_enqueue_style(
			'assam-explorer-about-us',
			get_template_directory_uri() . '/assets/css/about-us.css',
			array( 'assam-explorer-style' ),
			ASSAM_EXPLORER_VERSION
		);
	}

	wp_enqueue_script(
		'assam-explorer-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		ASSAM_EXPLORER_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'assam_explorer_scripts' );
