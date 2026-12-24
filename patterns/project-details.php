<?php
/**
 * Title: Project details
 * Slug: sudofolio/project-details
 * Categories: portfolio
 * Description: Role, tools, year and source link in four columns.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","width":"2px","style":"solid"}},"spacing":{"padding":{"top":"0.85rem"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:0.85rem"><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Role', 'sudofolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Author and maintainer', 'sudofolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","width":"2px","style":"solid"}},"spacing":{"padding":{"top":"0.85rem"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:0.85rem"><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Built with', 'sudofolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Go, Postgres', 'sudofolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","width":"2px","style":"solid"}},"spacing":{"padding":{"top":"0.85rem"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:0.85rem"><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Year', 'sudofolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:normal;font-weight:600">2026</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","width":"2px","style":"solid"}},"spacing":{"padding":{"top":"0.85rem"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:0.85rem"><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Source', 'sudofolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:normal;font-weight:600"><a href="https://github.com/"><?php esc_html_e( 'View repository', 'sudofolio' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
