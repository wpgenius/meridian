<?php
/**
 * Title: Work page
 * Slug: shaili/page-work
 * Categories: shaili-pages, featured
 * Keywords: work, portfolio, case studies, outcomes
 * Description: Case-study rows that lead with results, followed by a call to action.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1200
 *
 * @package Shaili
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Work', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'Outcomes, not a <em>portfolio</em>.', 'shaili' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php esc_html_e( 'A few representative examples of recent work, anonymised to respect client trust. The numbers are real; the names are not.', 'shaili' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|12","bottom":"var:preset|spacing|12"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--12);margin-bottom:var(--wp--preset--spacing--12)"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"shaili/outcomes-list"} /-->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|12","bottom":"var:preset|spacing|12"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--12);margin-bottom:var(--wp--preset--spacing--12)"/>
<!-- /wp:separator -->

<!-- wp:pattern {"slug":"shaili/next-step"} /-->
