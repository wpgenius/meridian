<?php
/**
 * Title: Now page
 * Slug: meridian/page-now
 * Categories: meridian-pages, featured
 * Keywords: now, current, focus, updates
 * Description: A dated snapshot of what you are focused on this month.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1200
 *
 * @package Meridian
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Now', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'What I’m doing <em>this</em> month.', 'meridian' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php esc_html_e( 'Last updated: Month Year', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php esc_html_e( 'This is a now page — an honest snapshot of what I am focused on right now. Not a long-running bio. It changes every month or so.', 'meridian' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|12","bottom":"var:preset|spacing|12"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--12);margin-bottom:var(--wp--preset--spacing--12)"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"meridian/now-list"} /-->
