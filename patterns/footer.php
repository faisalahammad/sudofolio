<?php
/**
 * Title: Footer with a large email address
 * Slug: sudofolio/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A colored footer with a large email address, social links and a copyright line.
 *
 * @package Sudofolio
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-3","textColor":"ink","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-ink-color has-accent-3-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"style":{"typography":{"fontSize":"clamp(2rem, 7.4vw, 6.75rem)","fontStyle":"normal","fontWeight":"600","letterSpacing":"-0.04em","lineHeight":"1.05"}},"fontFamily":"display"} -->
<p class="has-display-font-family" style="font-size:clamp(2rem, 7.4vw, 6.75rem);font-style:normal;font-weight:600;letter-spacing:-0.04em;line-height:1.05"><a href="mailto:hello@example.com"><?php echo esc_html_x( 'hello@example.com', 'Sample email address', 'sudofolio' ); ?></a>;</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--50)"><!-- wp:social-links {"iconColor":"ink","iconColorValue":"#1D1533","showLabels":true,"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"top":"0.5rem","left":"1.25rem"}}}} -->
<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"https://github.com/","service":"github"} /-->

<!-- wp:social-link {"url":"https://www.linkedin.com/","service":"linkedin"} /-->

<!-- wp:social-link {"url":"<?php echo esc_url( get_feed_link() ); ?>","service":"feed"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"0.25rem","left":"1.25rem"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":"1.55"}},"fontSize":"medium","fontFamily":"body"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php
printf(
	/* translators: %s: theme name, linked to the theme author's website. */
	esc_html__( 'Built with %s', 'sudofolio' ),
	'<a href="' . esc_url( 'https://faisalahammad.com' ) . '" rel="nofollow">Sudofolio</a>'
);
?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
