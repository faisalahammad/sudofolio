<?php
/**
 * Title: Project covers
 * Slug: sudofolio/projects
 * Categories: portfolio, posts
 * Description: The four latest posts from the Projects category, with symbol covers in a staggered grid.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

$sudofolio_category = get_category_by_slug( 'projects' );
$sudofolio_link     = $sudofolio_category ? get_category_link( $sudofolio_category ) : '';
$sudofolio_title    = $sudofolio_category ? $sudofolio_category->name : __( 'From the archive', 'sudofolio' );
$sudofolio_query    = array(
	'perPage'  => 4,
	'pages'    => 0,
	'offset'   => 0,
	'postType' => 'post',
	'order'    => $sudofolio_category ? 'desc' : 'asc',
	'orderBy'  => 'date',
	'author'   => '',
	'search'   => '',
	'exclude'  => array(),
	'sticky'   => 'exclude',
	'inherit'  => false,
);

if ( $sudofolio_category ) {
	$sudofolio_query['taxQuery'] = array( 'category' => array( $sudofolio_category->term_id ) );
}

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( $sudofolio_title ); ?></h2>
<!-- /wp:heading --><?php if ( $sudofolio_link ) : ?>

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}}} -->
<p style="font-style:normal;font-weight:500"><a href="<?php echo esc_url( $sudofolio_link ); ?>"><?php esc_html_e( 'All projects', 'sudofolio' ); ?></a></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:query {"query":<?php echo wp_json_encode( $sudofolio_query ); ?>,"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"is-style-sudofolio-staggered"} -->
<!-- wp:post-featured-image {"className":"is-style-sudofolio-cover"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.35rem","margin":{"top":"1.25rem"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:1.25rem"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"title"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
