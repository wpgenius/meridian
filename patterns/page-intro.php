<?php
/**
 * Title: Page intro
 * Slug: shaili/page-intro
 * Categories: shaili-sections, header
 * Keywords: intro, page header, title, heading
 * Description: An eyebrow label, a large title and an introduction for the top of a page.
 *
 * @package Shaili
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Page intro', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'About', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'A short, <em>confident</em> page title.', 'shaili' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php esc_html_e( 'One or two sentences that tell visitors what this page is about and why it matters to them.', 'shaili' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
