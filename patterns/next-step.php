<?php
/**
 * Title: Next step
 * Slug: meridian/next-step
 * Categories: meridian-sections, call-to-action
 * Keywords: call to action, contact, book, cta
 * Description: A closing call to action with a short paragraph, a button and a contact line.
 *
 * @package Meridian
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Next step', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Next step', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Let’s see if we’re a fit.', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'If you would like a calm, capable partner in your corner, book a short call. Worst case, you walk away with a clearer view of your own situation.', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"meridian-icon-calendar"} -->
<div class="wp-block-button meridian-icon-calendar"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@example.com?subject=' . rawurlencode( __( 'Discovery call', 'meridian' ) ) ); ?>"><?php esc_html_e( 'Book a discovery call', 'meridian' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"xs"} -->
<p class="has-muted-color has-text-color has-xs-font-size"><?php echo wp_kses( __( 'Or write directly: <a href="mailto:hello@example.com">hello@example.com</a>', 'meridian' ), array( 'a' => array( 'href' => array() ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
