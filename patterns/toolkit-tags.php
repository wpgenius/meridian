<?php
/**
 * Title: Toolkit tags
 * Slug: shaili/toolkit-tags
 * Categories: shaili-sections
 * Keywords: skills, tools, stack, tags
 * Description: A heading and a wrap of pill-shaped tags for skills, tools or topics.
 *
 * @package Shaili
 */

$shaili_tags = array(
	__( 'Strategy', 'shaili' ),
	__( 'Planning', 'shaili' ),
	__( 'Operations', 'shaili' ),
	__( 'Product', 'shaili' ),
	__( 'Writing', 'shaili' ),
	__( 'Facilitation', 'shaili' ),
	__( 'Mentoring', 'shaili' ),
	__( 'Public speaking', 'shaili' ),
	__( 'Research', 'shaili' ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Toolkit', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Toolkit', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The dependable parts of the work', 'shaili' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<?php
foreach ( $shaili_tags as $shaili_tag ) :
	?>
<!-- wp:paragraph {"className":"is-style-shaili-pill"} -->
<p class="is-style-shaili-pill"><?php echo esc_html( $shaili_tag ); ?></p>
<!-- /wp:paragraph -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
