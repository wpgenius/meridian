<?php
/**
 * Title: Footer
 * Slug: meridian/hidden-footer
 * Inserter: no
 *
 * @package Meridian
 */

?>
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|10"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-bottom:var(--wp--preset--spacing--10)"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|rule","width":"1px","style":"solid"}},"spacing":{"padding":{"top":"var:preset|spacing|6"},"blockGap":"var:preset|spacing|3"}},"textColor":"muted","fontSize":"sm","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-muted-color has-text-color has-sm-font-size" style="border-top-color:var(--wp--preset--color--rule);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--6)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"style":{"typography":{"fontWeight":"400","letterSpacing":"0"}},"textColor":"muted","fontSize":"sm","fontFamily":"inter"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p>
<?php
printf(
	/* translators: %s: link to WordPress.org */
	esc_html__( 'Proudly powered by %s', 'meridian' ),
	'<a href="' . esc_url( __( 'https://wordpress.org', 'meridian' ) ) . '" rel="nofollow">WordPress</a>'
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
