<?php
/**
 * Title: Newsletter card
 * Slug: meridian/newsletter-card
 * Categories: meridian-sections, call-to-action
 * Keywords: newsletter, subscribe, email, signup, form
 * Description: A sign-up card. The theme does not send email: replace the button with the form block from your newsletter plugin, and the card styles its email field and button to match.
 *
 * @package Meridian
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Newsletter', 'Block name', 'meridian' ); ?>"},"className":"is-style-meridian-card meridian-newsletter","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|8","right":"var:preset|spacing|8"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-meridian-card meridian-newsletter" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--8);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--8)"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><?php esc_html_e( 'Get notified when I publish', 'meridian' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php esc_html_e( 'Occasional notes on the work and the long game of running a practice. No spam — unsubscribe any time.', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"meridian-icon-mail"} -->
<div class="wp-block-button meridian-icon-mail"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@example.com?subject=' . rawurlencode( __( 'Subscribe', 'meridian' ) ) ); ?>"><?php esc_html_e( 'Subscribe', 'meridian' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
