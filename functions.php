<?php
/**
 * Sudofolio functions and definitions.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/block-styles.php';
require get_template_directory() . '/inc/queries.php';
require get_template_directory() . '/inc/symbols.php';

if ( ! function_exists( 'sudofolio_setup' ) ) {
	/**
	 * Loads the stylesheet in the editor, so it matches the front end.
	 *
	 * @since 0.1.0
	 */
	function sudofolio_setup() {
		add_editor_style( array( 'style.css', 'assets/css/editor.css' ) );
	}
}
add_action( 'after_setup_theme', 'sudofolio_setup' );

if ( ! function_exists( 'sudofolio_enqueue_styles' ) ) {
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * @since 0.1.0
	 */
	function sudofolio_enqueue_styles() {
		wp_enqueue_style(
			'sudofolio-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'sudofolio_enqueue_styles' );
