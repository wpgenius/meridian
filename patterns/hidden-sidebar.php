<?php
/**
 * Title: Sidebar
 * Slug: shaili/hidden-sidebar
 * Inserter: no
 *
 * @package Shaili
 */

?>
<!-- wp:group {"className":"shaili-sidebar__inner","style":{"spacing":{"padding":{"top":"var:preset|spacing|8","bottom":"var:preset|spacing|8","left":"var:preset|spacing|8","right":"var:preset|spacing|8"},"blockGap":"var:preset|spacing|6"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group shaili-sidebar__inner" style="padding-top:var(--wp--preset--spacing--8);padding-right:var(--wp--preset--spacing--8);padding-bottom:var(--wp--preset--spacing--8);padding-left:var(--wp--preset--spacing--8)"><!-- wp:group {"className":"shaili-sidebar__brand","style":{"spacing":{"blockGap":"var:preset|spacing|1"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group shaili-sidebar__brand"><!-- wp:group {"className":"shaili-sidebar__top","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|4"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group shaili-sidebar__top" style="margin-bottom:var(--wp--preset--spacing--4)"><!-- wp:site-logo {"width":88} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","className":"shaili-theme-toggle"} -->
<div class="wp-block-button shaili-theme-toggle"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Switch colour mode', 'shaili' ); ?></button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"shaili-sidebar__about","style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group shaili-sidebar__about"><!-- wp:pattern {"slug":"shaili/status-card"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"shaili-icon-calendar"} -->
<div class="wp-block-button shaili-icon-calendar"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:hello@example.com?subject=' . rawurlencode( __( 'Discovery call', 'shaili' ) ) ); ?>"><?php esc_html_e( 'Book a discovery call', 'shaili' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr_x( 'Main', 'Navigation menu label', 'shaili' ); ?>","className":"shaili-sidebar-nav","layout":{"type":"flex","orientation":"vertical"}} /-->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:group {"className":"shaili-sidebar__contact","style":{"spacing":{"blockGap":"var:preset|spacing|5"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group shaili-sidebar__contact"><!-- wp:group {"className":"shaili-contact","style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"textColor":"muted","fontSize":"sm","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group shaili-contact has-muted-color has-text-color has-sm-font-size"><!-- wp:paragraph {"className":"shaili-icon-mail"} -->
<p class="shaili-icon-mail"><a href="mailto:hello@example.com">hello@example.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shaili-icon-globe"} -->
<p class="shaili-icon-globe"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"shaili-icon-location"} -->
<p class="shaili-icon-location"><?php esc_html_e( 'Your city, Country', 'shaili' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-shaili-boxed"} -->
<ul class="wp-block-social-links has-small-icon-size is-style-shaili-boxed"><!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"github"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
