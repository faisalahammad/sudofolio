<?php
/**
 * Title: Blog title
 * Slug: sudofolio/blog-title
 * Inserter: no
 *
 * @package Sudofolio
 * @since 0.1.0
 */

$sudofolio_page  = (int) get_option( 'page_for_posts' );
$sudofolio_title = $sudofolio_page ? get_the_title( $sudofolio_page ) : __( 'Blog', 'sudofolio' );

?>
<!-- wp:heading {"level":1,"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"fontSize":"giant"} -->
<h1 class="wp-block-heading alignwide has-giant-font-size" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html( $sudofolio_title ); ?></h1>
<!-- /wp:heading -->

<!-- wp:categories {"className":"alignwide is-style-sudofolio-inline"} /-->
