<?php
/**
 * Title: 404 content
 * Slug: shaili/hidden-404
 * Inserter: no
 *
 * @package Shaili
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Error 404', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'This page has <em>wandered</em> off.', 'shaili' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php esc_html_e( 'The page you are looking for may have been moved or deleted. Try a search, or head back to the home page.', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"shaili/hidden-search-form"} /--></div>
<!-- /wp:group -->
