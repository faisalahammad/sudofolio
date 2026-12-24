<?php
/**
 * Title: Project navigation
 * Slug: sudofolio/project-navigation
 * Inserter: no
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:group {"tagName":"nav","align":"wide","className":"sudofolio-post-nav","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"stretch"},"ariaLabel":"<?php esc_attr_e( 'Project navigation', 'sudofolio' ); ?>"} -->
<nav aria-label="<?php esc_attr_e( 'Project navigation', 'sudofolio' ); ?>" class="wp-block-group alignwide sudofolio-post-nav" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:post-navigation-link {"type":"previous","label":"<?php esc_attr_e( 'Previous project', 'sudofolio' ); ?>","showTitle":true,"taxonomy":"category"} /-->

<!-- wp:post-navigation-link {"label":"<?php esc_attr_e( 'Next project', 'sudofolio' ); ?>","showTitle":true,"taxonomy":"category"} /--></nav>
<!-- /wp:group -->
