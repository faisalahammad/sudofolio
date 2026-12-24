<?php
/**
 * Title: Post list as symbol covers
 * Slug: sudofolio/post-covers
 * Inserter: no
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"is-style-sudofolio-staggered"} -->
<!-- wp:post-featured-image {"className":"is-style-sudofolio-cover"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.35rem","margin":{"top":"1.25rem"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="margin-top:1.25rem"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"title"} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"<?php esc_attr_e( 'Newer posts', 'sudofolio' ); ?>"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"<?php esc_attr_e( 'Older posts', 'sudofolio' ); ?>"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing here yet. Try a search instead.', 'sudofolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search this site', 'sudofolio' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'sudofolio' ); ?>"} /-->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
