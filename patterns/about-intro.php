<?php
/**
 * Title: About introduction with portrait
 * Slug: sudofolio/about-intro
 * Categories: about, featured
 * Description: A large heading and short bio next to a colored portrait area.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--50)"><!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'I like software that stays quiet', 'sudofolio' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'I am Faisal Ahammad, a web developer. I build WordPress themes, plugins and small tools, and I write about what I learn along the way.', 'sudofolio' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Add a second paragraph about how you work, what you care about and the kind of project you would like to hear about.', 'sudofolio' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:group {"metadata":{"name":"<?php esc_attr_e( 'Portrait (replace with your photo)', 'sudofolio' ); ?>"},"style":{"dimensions":{"minHeight":"clamp(18rem, 40vw, 34rem)"}},"backgroundColor":"accent-5","textColor":"ink","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group has-ink-color has-accent-5-background-color has-text-color has-background" style="min-height:clamp(18rem, 40vw, 34rem)"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(8rem, 20vw, 17rem)","fontStyle":"normal","fontWeight":"700","lineHeight":"1"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="font-size:clamp(8rem, 20vw, 17rem);font-style:normal;font-weight:700;line-height:1">@</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
