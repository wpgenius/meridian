<?php
/**
 * Title: Community highlights
 * Slug: meridian/highlights-list
 * Categories: meridian-sections
 * Keywords: community, volunteering, highlights, about
 * Description: A short paragraph followed by a dashed list of highlights, such as community roles.
 *
 * @package Meridian
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Community', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Community', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Giving back, in the open', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php echo wp_kses( __( 'I have been part of my local community for years — as a speaker, organiser and volunteer. Most recently as a speaker at <strong>Event Name</strong>, and part of the organising team for <strong>Another Event</strong>.', 'meridian' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-meridian-dash"} -->
<ul class="wp-block-list is-style-meridian-dash"><!-- wp:list-item -->
<li><?php esc_html_e( 'Speaker — Event Name', 'meridian' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Organising team — Another Event', 'meridian' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Volunteer and mentor — local meetups', 'meridian' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
