<?php
/**
 * Title: Post header with symbol
 * Slug: sudofolio/post-header
 * Categories: posts
 * Description: The post title in a colored panel, next to the symbol or featured image.
 * Inserter: no
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-sudofolio-panel","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide is-style-sudofolio-panel"><!-- wp:group {"className":"sudofolio-panel-text","layout":{"type":"default"}} -->
<div class="wp-block-group sudofolio-panel-text"><!-- wp:group {"style":{"spacing":{"blockGap":"0.35em"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-date /-->

<!-- wp:post-terms {"term":"category","prefix":"<?php esc_attr_e( 'in ', 'sudofolio' ); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":1} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"className":"is-style-sudofolio-cover"} /--></div>
<!-- /wp:group -->
