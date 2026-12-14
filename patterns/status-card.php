<?php
/**
 * Title: Availability card
 * Slug: meridian/status-card
 * Categories: meridian-sidebar
 * Keywords: status, availability, capacity, card, sidebar
 * Description: A small card that tells visitors whether you are taking new work. Made for the sidebar.
 *
 * @package Meridian
 */

?>
<!-- wp:group {"className":"is-style-meridian-card meridian-status","style":{"spacing":{"blockGap":"var:preset|spacing|2","padding":{"top":"var:preset|spacing|4","bottom":"var:preset|spacing|4","left":"var:preset|spacing|4","right":"var:preset|spacing|4"}}},"fontSize":"sm","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-meridian-card meridian-status has-sm-font-size" style="padding-top:var(--wp--preset--spacing--4);padding-right:var(--wp--preset--spacing--4);padding-bottom:var(--wp--preset--spacing--4);padding-left:var(--wp--preset--spacing--4)"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow meridian-dot"} -->
<p class="is-style-meridian-eyebrow meridian-dot"><?php esc_html_e( 'Limited capacity', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"contrast"} -->
<p class="has-contrast-color has-text-color" style="font-weight:500"><?php esc_html_e( '2 client slots open', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Next start: next quarter', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:separator {"className":"is-style-meridian-dashed"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-meridian-dashed"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"textColor":"muted"} -->
<p class="has-muted-color has-text-color" style="font-style:italic"><?php esc_html_e( 'Heads-down on a big project this month.', 'meridian' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
