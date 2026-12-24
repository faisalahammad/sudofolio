<?php
/**
 * Title: Post navigation
 * Slug: sudofolio/post-navigation
 * Inserter: no
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:group {"tagName":"nav","align":"wide","className":"sudofolio-post-nav","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"stretch"},"ariaLabel":"<?php esc_attr_e( 'Post navigation', 'sudofolio' ); ?>"} -->
<nav aria-label="<?php esc_attr_e( 'Post navigation', 'sudofolio' ); ?>" class="wp-block-group alignwide sudofolio-post-nav" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-navigation-link {"type":"previous","label":"<?php esc_attr_e( 'Previous post', 'sudofolio' ); ?>","showTitle":true} /-->

<!-- wp:post-navigation-link {"label":"<?php esc_attr_e( 'Next post', 'sudofolio' ); ?>","showTitle":true} /--></nav>
<!-- /wp:group -->
