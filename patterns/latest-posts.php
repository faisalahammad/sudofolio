<?php
/**
 * Title: Latest posts
 * Slug: sudofolio/latest-posts
 * Categories: posts
 * Description: The four latest blog posts as ruled rows with symbol tiles.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

$sudofolio_category = get_category_by_slug( 'projects' );
$sudofolio_page     = (int) get_option( 'page_for_posts' );
$sudofolio_link     = $sudofolio_page ? get_permalink( $sudofolio_page ) : '';
$sudofolio_query    = array(
	'perPage'  => 4,
	'pages'    => 0,
	'offset'   => 0,
	'postType' => 'post',
	'order'    => 'desc',
	'orderBy'  => 'date',
	'author'   => '',
	'search'   => '',
	'exclude'  => array(),
	'sticky'   => '',
	'inherit'  => false,
);

if ( $sudofolio_category ) {
	$sudofolio_query['taxQuery'] = array( 'exclude' => array( 'category' => array( $sudofolio_category->term_id ) ) );
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Blog', 'sudofolio' ); ?></h2>
<!-- /wp:heading --><?php if ( $sudofolio_link ) : ?>

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}}} -->
<p style="font-style:normal;font-weight:500"><a href="<?php echo esc_url( $sudofolio_link ); ?>"><?php esc_html_e( 'All posts', 'sudofolio' ); ?></a></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:query {"query":<?php echo wp_json_encode( $sudofolio_query ); ?>,"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"is-style-sudofolio-rows"} -->
<!-- wp:group {"className":"is-style-sudofolio-panel","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-sudofolio-panel"><!-- wp:post-featured-image {"className":"is-style-sudofolio-tile"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"title"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /--></div>
<!-- /wp:group -->

<!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
