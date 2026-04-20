<?php
/**
 * Powder Child theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue parent and child theme styles.
 */
function powder_child_enqueue_styles() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'powder-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		$theme->parent() ? $theme->parent()->get( 'Version' ) : null
	);

	wp_enqueue_style(
		'powder-child-style',
		get_stylesheet_uri(),
		array( 'powder-parent-style' ),
		$theme->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'powder_child_enqueue_styles' );
