<?php
/**
 * Sample content for local development and tests.
 *
 * @package Sudofolio
 */

$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
$GLOBALS['wp_rewrite']->flush_rules();
wp_delete_post( 1, true );

$sudofolio_projects = wp_insert_term( 'Projects', 'category', array( 'slug' => 'projects' ) );
$sudofolio_projects = (int) $sudofolio_projects['term_id'];

foreach ( array( 'Slowlane', 'Tailcoat', 'Pocket Schema', 'Ferry Times' ) as $sudofolio_index => $sudofolio_name ) {
	wp_insert_post(
		array(
			'post_title'    => $sudofolio_name,
			'post_excerpt'  => 'A short summary of the project.',
			'post_content'  => '<!-- wp:paragraph --><p>What the project does.</p><!-- /wp:paragraph -->',
			'post_status'   => 'publish',
			'post_date'     => sprintf( '2026-0%d-10 09:00:00', $sudofolio_index + 1 ),
			'post_category' => array( $sudofolio_projects ),
			'page_template' => 'single-project',
		)
	);
}

$sudofolio_code = '<!-- wp:code --><pre class="wp-block-code"><code>' . str_repeat( 'const veryLongLine = true; ', 12 ) . '</code></pre><!-- /wp:code -->';

foreach ( array( 'First post', 'Middle post', 'Last post' ) as $sudofolio_index => $sudofolio_name ) {
	wp_insert_post(
		array(
			'post_title'   => $sudofolio_name,
			'post_excerpt' => 'A short summary of the post.',
			'post_content' => '<!-- wp:paragraph --><p>Some text before the code.</p><!-- /wp:paragraph -->' . $sudofolio_code,
			'post_status'  => 'publish',
			'post_date'    => sprintf( '2026-0%d-20 09:00:00', $sudofolio_index + 1 ),
		)
	);
}
