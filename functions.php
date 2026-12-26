<?php
/**
 * Siege Analytics Theme Functions
 *
 * @package siege-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function siege_theme_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'siege-theme' ),
		'footer'  => __( 'Footer Navigation', 'siege-theme' ),
	) );
}
add_action( 'after_setup_theme', 'siege_theme_setup' );

/**
 * Enqueue theme styles.
 *
 * Fonts (Archivo, Newsreader, Spline Sans Mono) are self-hosted and declared
 * in theme.json, so no external font request is made.
 */
function siege_theme_enqueue_styles() {
	wp_enqueue_style(
		'siege-theme-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_style(
		'siege-theme-custom',
		get_theme_file_uri( 'assets/css/custom.css' ),
		array( 'siege-theme-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'siege_theme_enqueue_styles' );

/**
 * Register block pattern categories.
 */
function siege_theme_register_pattern_categories() {
	register_block_pattern_category( 'siege-hero', array(
		'label' => __( 'Siege Hero Sections', 'siege-theme' ),
	) );
	register_block_pattern_category( 'siege-services', array(
		'label' => __( 'Siege Services', 'siege-theme' ),
	) );
	register_block_pattern_category( 'siege-content', array(
		'label' => __( 'Siege Content', 'siege-theme' ),
	) );
}
add_action( 'init', 'siege_theme_register_pattern_categories' );

/**
 * Register a block-binding source for the current year.
 *
 * Used by the footer copyright so the year is always current and no literal
 * year is baked into the template markup. Requires WordPress 6.5+.
 */
function siege_theme_register_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'siege/current-year',
		array(
			'label'              => __( 'Current Year (copyright)', 'siege-theme' ),
			'get_value_callback' => function () {
				return '© ' . wp_date( 'Y' );
			},
		)
	);
}
add_action( 'init', 'siege_theme_register_bindings' );

/**
 * Allow SVG uploads.
 *
 * SVGs are used for logo, illustrations, and data visualizations.
 * WordPress blocks SVG by default; this adds it to allowed MIME types.
 */
function siege_theme_allow_svg( $mimes ) {
	// SVGs can carry scripts; only users trusted with unfiltered HTML may upload them.
	if ( ! current_user_can( 'unfiltered_html' ) ) {
		return $mimes;
	}
	$mimes['svg']  = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'siege_theme_allow_svg' );

/**
 * Fix SVG display in media library.
 */
function siege_theme_fix_svg_display( $response, $attachment, $meta ) {
	if ( $response['mime'] === 'image/svg+xml' ) {
		$response['sizes'] = array(
			'full' => array(
				'url' => $response['url'],
			),
		);
	}
	return $response;
}
add_filter( 'wp_prepare_attachment_for_js', 'siege_theme_fix_svg_display', 10, 3 );
