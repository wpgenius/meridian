<?php
/**
 * Title: 404 content
 * Slug: meridian/hidden-404
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Error 404', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'This page has <em>wandered</em> off.', 'meridian' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php esc_html_e( 'The page you are looking for may have been moved or deleted. Try a search, or head back to the home page.', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"meridian/hidden-search-form"} /--></div>
<!-- /wp:group -->
