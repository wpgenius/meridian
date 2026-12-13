<?php
/**
 * Title: Toolkit tags
 * Slug: meridian/toolkit-tags
 * Categories: meridian-sections
 * Keywords: skills, tools, stack, tags
 * Description: A heading and a wrap of pill-shaped tags for skills, tools or topics.
 *
 * @package Meridian
 */

$meridian_tags = array(
	__( 'Strategy', 'meridian' ),
	__( 'Planning', 'meridian' ),
	__( 'Operations', 'meridian' ),
	__( 'Product', 'meridian' ),
	__( 'Writing', 'meridian' ),
	__( 'Facilitation', 'meridian' ),
	__( 'Mentoring', 'meridian' ),
	__( 'Public speaking', 'meridian' ),
	__( 'Research', 'meridian' ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Toolkit', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Toolkit', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The dependable parts of the work', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<?php
foreach ( $meridian_tags as $meridian_tag ) :
	?>
<!-- wp:paragraph {"className":"is-style-meridian-pill"} -->
<p class="is-style-meridian-pill"><?php echo esc_html( $meridian_tag ); ?></p>
<!-- /wp:paragraph -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
