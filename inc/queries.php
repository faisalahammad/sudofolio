<?php
/**
 * Small adjustments to what the front page and the blog page show.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'sudofolio_front_page_template' ) ) {
	/**
	 * Respects the Reading settings.
	 *
	 * The front-page template is only used when the homepage shows the latest posts.
	 * When a static page is chosen, that page and its own template are shown instead.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $templates Template file names.
	 * @return string[]
	 */
	function sudofolio_front_page_template( $templates ) {
		return 'page' === get_option( 'show_on_front' ) ? array() : $templates;
	}
}
add_filter( 'frontpage_template_hierarchy', 'sudofolio_front_page_template' );

if ( ! function_exists( 'sudofolio_separate_projects' ) ) {
	/**
	 * Leaves projects out of the blog list, because they have their own section and archive.
	 *
	 * Does nothing unless the site has a category with the slug "projects".
	 *
	 * @since 0.1.0
	 *
	 * @param WP_Query $query The query about to run.
	 */
	function sudofolio_separate_projects( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
			return;
		}

		$category = get_category_by_slug( 'projects' );
		if ( ! $category ) {
			return;
		}

		$excluded   = (array) $query->get( 'category__not_in' );
		$excluded[] = $category->term_id;
		$query->set( 'category__not_in', array_filter( $excluded ) );
	}
}
add_action( 'pre_get_posts', 'sudofolio_separate_projects' );

if ( ! function_exists( 'sudofolio_exclude_projects_from_post_navigation' ) ) {
	/**
	 * Keeps projects out of the previous and next links on blog posts.
	 *
	 * @since 0.1.0
	 *
	 * @param int[]|string $excluded_terms Term IDs to leave out.
	 * @return int[]|string
	 */
	function sudofolio_exclude_projects_from_post_navigation( $excluded_terms ) {
		$category = get_category_by_slug( 'projects' );
		if ( ! $category || has_category( $category->term_id ) ) {
			return $excluded_terms;
		}

		$excluded_terms   = is_array( $excluded_terms ) ? $excluded_terms : wp_parse_id_list( $excluded_terms );
		$excluded_terms[] = $category->term_id;

		return $excluded_terms;
	}
}
add_filter( 'get_previous_post_excluded_terms', 'sudofolio_exclude_projects_from_post_navigation' );
add_filter( 'get_next_post_excluded_terms', 'sudofolio_exclude_projects_from_post_navigation' );

if ( ! function_exists( 'sudofolio_exclude_categories_from_query_loop' ) ) {
	/**
	 * Applies the excluded categories of a Query Loop block in older WordPress versions.
	 *
	 * Older versions ignore the "exclude" part of the block's taxonomy settings.
	 *
	 * @since 0.1.0
	 *
	 * @param array    $query Query arguments.
	 * @param WP_Block $block Block instance.
	 * @return array
	 */
	function sudofolio_exclude_categories_from_query_loop( $query, $block ) {
		if ( empty( $block->context['query']['taxQuery']['exclude']['category'] ) ) {
			return $query;
		}

		$excluded = wp_parse_id_list( $block->context['query']['taxQuery']['exclude']['category'] );
		$current  = isset( $query['category__not_in'] ) ? (array) $query['category__not_in'] : array();

		$query['category__not_in'] = array_unique( array_merge( $current, $excluded ) );

		return $query;
	}
}
add_filter( 'query_loop_block_query_vars', 'sudofolio_exclude_categories_from_query_loop', 10, 2 );
