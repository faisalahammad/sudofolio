<?php
/**
 * Block styles. Their CSS lives in style.css.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'sudofolio_register_block_styles' ) ) {
	/**
	 * Registers the theme's block styles.
	 *
	 * @since 0.1.0
	 */
	function sudofolio_register_block_styles() {
		$styles = array(
			'core/group'               => array(
				'sudofolio-braces' => __( 'Curly braces', 'sudofolio' ),
				'sudofolio-panel'  => __( 'Symbol panel', 'sudofolio' ),
			),
			'core/post-featured-image' => array(
				'sudofolio-cover' => __( 'Symbol cover', 'sudofolio' ),
				'sudofolio-tile'  => __( 'Symbol tile', 'sudofolio' ),
			),
			'core/post-template'       => array(
				'sudofolio-staggered' => __( 'Staggered', 'sudofolio' ),
				'sudofolio-rows'      => __( 'Ruled rows', 'sudofolio' ),
				'sudofolio-lead'      => __( 'Ruled rows, large first post', 'sudofolio' ),
			),
			'core/categories'          => array(
				'sudofolio-inline' => __( 'In a line', 'sudofolio' ),
			),
		);

		foreach ( $styles as $block => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
}
add_action( 'init', 'sudofolio_register_block_styles' );
