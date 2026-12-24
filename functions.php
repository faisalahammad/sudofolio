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

if ( ! function_exists( 'sudofolio_comment_form_heading' ) ) {
	/**
	 * Uses a second level heading for the comment form, so no heading level is skipped.
	 *
	 * @since 0.1.0
	 *
	 * @param array $defaults Default comment form arguments.
	 * @return array
	 */
	function sudofolio_comment_form_heading( $defaults ) {
		$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title">';
		$defaults['title_reply_after']  = '</h2>';

		return $defaults;
	}
}
add_filter( 'comment_form_defaults', 'sudofolio_comment_form_heading' );

if ( ! function_exists( 'sudofolio_focusable_code' ) ) {
	/**
	 * Lets keyboard users scroll long lines in the Code block.
	 *
	 * @since 0.1.0
	 *
	 * @param string $block_content Rendered block.
	 * @return string
	 */
	function sudofolio_focusable_code( $block_content ) {
		$processor = new WP_HTML_Tag_Processor( $block_content );
		if ( $processor->next_tag( 'pre' ) ) {
			$processor->set_attribute( 'tabindex', '0' );
		}

		return $processor->get_updated_html();
	}
}
add_filter( 'render_block_core/code', 'sudofolio_focusable_code' );
