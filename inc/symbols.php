<?php
/**
 * Code symbols: the covers shown when a post has no featured image.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'sudofolio_get_symbol' ) ) {
	/**
	 * Picks a symbol and a color for a post. The same post always gets the same pair.
	 *
	 * @since 0.1.0
	 *
	 * @param int $post_id Post ID.
	 * @return array {
	 *     @type string $glyph  The characters to show.
	 *     @type string $shift  Vertical correction, so the glyph looks centered.
	 *     @type int    $accent Number of the accent color, 1 to 5.
	 * }
	 */
	function sudofolio_get_symbol( $post_id ) {
		$post_id = absint( $post_id );
		$symbols = array(
			array( '&&', '0em' ),
			array( ';', '-0.08em' ),
			array( '[ ]', '-0.08em' ),
			array( '~/', '-0.04em' ),
			array( '=>', '-0.08em' ),
			array( '*', '0.2em' ),
			array( '#', '0em' ),
			array( '?', '0em' ),
			array( '::', '-0.08em' ),
			array( '!', '0em' ),
			array( '||', '-0.04em' ),
			array( '<>', '-0.08em' ),
		);
		$symbol  = $symbols[ $post_id % count( $symbols ) ];

		return array(
			'glyph'  => $symbol[0],
			'shift'  => $symbol[1],
			'accent' => ( $post_id % 5 ) + 1,
		);
	}
}

if ( ! function_exists( 'sudofolio_render_symbol' ) ) {
	/**
	 * Shows a code symbol where a post has no featured image.
	 *
	 * Only runs for Featured Image blocks that use one of the two symbol styles.
	 *
	 * @since 0.1.0
	 *
	 * @param string   $block_content Rendered block.
	 * @param array    $block         Parsed block.
	 * @param WP_Block $instance      Block instance.
	 * @return string
	 */
	function sudofolio_render_symbol( $block_content, $block, $instance ) {
		if ( '' !== trim( $block_content ) || empty( $instance->context['postId'] ) ) {
			return $block_content;
		}

		$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( ! preg_match( '/\bis-style-sudofolio-(cover|tile)\b/', $class_name ) ) {
			return $block_content;
		}

		$symbol  = sudofolio_get_symbol( $instance->context['postId'] );
		$classes = 'wp-block-post-featured-image sudofolio-symbol ' . $class_name;
		if ( ! empty( $block['attrs']['align'] ) ) {
			$classes .= ' align' . $block['attrs']['align'];
		}

		return sprintf(
			'<div class="%1$s sudofolio-accent-%2$d" style="--sudofolio-shift:%3$s" aria-hidden="true"><span class="sudofolio-symbol__glyph%4$s">%5$s</span></div>',
			esc_attr( $classes ),
			absint( $symbol['accent'] ),
			esc_attr( $symbol['shift'] ),
			1 === strlen( $symbol['glyph'] ) ? ' is-single' : '',
			esc_html( $symbol['glyph'] )
		);
	}
}
add_filter( 'render_block_core/post-featured-image', 'sudofolio_render_symbol', 10, 3 );

if ( ! function_exists( 'sudofolio_color_symbol_panel' ) ) {
	/**
	 * Gives a "Symbol panel" group the accent color of the post it belongs to.
	 *
	 * @since 0.1.0
	 *
	 * @param string $block_content Rendered block.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	function sudofolio_color_symbol_panel( $block_content, $block ) {
		$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( false === strpos( $class_name, 'is-style-sudofolio-panel' ) || ! get_the_ID() ) {
			return $block_content;
		}

		$symbol    = sudofolio_get_symbol( get_the_ID() );
		$processor = new WP_HTML_Tag_Processor( $block_content );
		if ( $processor->next_tag() ) {
			$processor->add_class( 'sudofolio-accent-' . $symbol['accent'] );
		}

		return $processor->get_updated_html();
	}
}
add_filter( 'render_block_core/group', 'sudofolio_color_symbol_panel', 10, 2 );
