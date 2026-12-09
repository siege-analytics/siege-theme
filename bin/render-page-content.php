<?php
/**
 * Render each patterns/page-*.php into plain block markup under content/.
 *
 * The patterns call get_theme_file_uri(), home_url() and esc_url(); this script
 * supplies minimal stand-ins so they can be rendered outside WordPress. The
 * output is the page content to load into the matching WordPress page (via the
 * block editor or the REST API) when the thin page templates ship.
 *
 * Usage:  php bin/render-page-content.php [site-url] [theme-url]
 *   site-url   default https://www.siegeanalytics.com
 *   theme-url  default <site-url>/wp-content/themes/siege-theme
 *
 * Writes only inside the theme's content/ directory.
 *
 * @package siege-theme
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$root      = dirname( __DIR__ );
$site_url  = rtrim( $argv[1] ?? 'https://www.siegeanalytics.com', '/' );
$theme_url = rtrim( $argv[2] ?? $site_url . '/wp-content/themes/siege-theme', '/' );

define( 'ABSPATH', $root . '/' );

function home_url( $path = '' ) {
	global $site_url;
	return $site_url . $path;
}

function get_theme_file_uri( $file = '' ) {
	global $theme_url;
	return $theme_url . '/' . ltrim( $file, '/' );
}

function esc_url( $url ) {
	return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' );
}

$out_dir = $root . '/content';
if ( ! is_dir( $out_dir ) && ! mkdir( $out_dir, 0755, true ) ) {
	fwrite( STDERR, "Cannot create $out_dir\n" );
	exit( 1 );
}

$count = 0;
foreach ( glob( $root . '/patterns/page-*.php' ) as $file ) {
	ob_start();
	include $file;
	$markup = trim( ob_get_clean() ) . "\n";

	if ( substr_count( $markup, '<!-- wp:' ) !== substr_count( $markup, '<!-- /wp:' ) + substr_count( $markup, ' /-->' ) ) {
		fwrite( STDERR, 'Unbalanced block comments in ' . basename( $file ) . "\n" );
		exit( 1 );
	}

	$slug = basename( $file, '.php' );
	file_put_contents( "$out_dir/$slug.html", $markup );
	echo "$slug.html  " . strlen( $markup ) . " bytes\n";
	$count++;
}

echo "$count page content files written to content/\n";
