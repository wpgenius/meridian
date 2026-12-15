<?php
/**
 * Title: Hero
 * Slug: meridian/hero
 * Categories: meridian-sections, featured
 * Keywords: hero, intro, about, headline, call to action
 * Description: A tagline pill, a large headline with an italic accent word, a short introduction and two buttons.
 *
 * @package Meridian
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Hero', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-badge"} -->
<p class="is-style-meridian-badge"><?php esc_html_e( 'A practice, not an agency.', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"4xl"} -->
<h1 class="wp-block-heading has-4-xl-font-size"><?php echo wp_kses( __( 'I help growing businesses do their <em>best</em> work — without the chaos.', 'meridian' ), array( 'em' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php esc_html_e( 'Hi, I’m Your Name. For more than a decade I have been doing one thing well: helping teams plan, build and run the things their business depends on. Most of my clients did not start with a brief. They started with a problem.', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"md"} -->
<p class="has-md-font-size"><?php echo wp_kses( __( 'I work as a <strong>small, focused practice</strong>: a few clients, long relationships and an honest second opinion when you need one.', 'meridian' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:buttons {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|2"}}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"meridian-icon-calendar"} -->
<div class="wp-block-button meridian-icon-calendar"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@example.com?subject=' . rawurlencode( __( 'Discovery call', 'meridian' ) ) ); ?>"><?php esc_html_e( 'Book a discovery call', 'meridian' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline meridian-icon-arrow"} -->
<div class="wp-block-button is-style-outline meridian-icon-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/work/' ) ); ?>"><?php esc_html_e( 'See recent work', 'meridian' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"xs"} -->
<p class="has-muted-color has-text-color has-xs-font-size"><?php esc_html_e( '30-minute call · No pitch deck · Bring your problem, not a brief.', 'meridian' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
