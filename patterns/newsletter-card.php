<?php
/**
 * Title: Newsletter card
 * Slug: shaili/newsletter-card
 * Categories: shaili-sections, call-to-action
 * Keywords: newsletter, subscribe, email, signup, form
 * Description: A sign-up card. The theme does not send email: replace the button with the form block from your newsletter plugin, and the card styles its email field and button to match.
 *
 * @package Shaili
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Newsletter', 'Block name', 'shaili' ); ?>"},"className":"is-style-shaili-card shaili-newsletter","style":{"spacing":{"blockGap":"var:preset|spacing|4","padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|8","right":"var:preset|spacing|8"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-shaili-card shaili-newsletter" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--8);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--8)"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><?php esc_html_e( 'Get notified when I publish', 'shaili' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"sm"} -->
<p class="has-muted-color has-text-color has-sm-font-size"><?php esc_html_e( 'Occasional notes on the work and the long game of running a practice. No spam — unsubscribe any time.', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"shaili-icon-mail"} -->
<div class="wp-block-button shaili-icon-mail"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@example.com?subject=' . rawurlencode( __( 'Subscribe', 'shaili' ) ) ); ?>"><?php esc_html_e( 'Subscribe', 'shaili' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
