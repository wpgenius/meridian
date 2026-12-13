<?php
/**
 * Title: Speaking topics
 * Slug: meridian/topics-tags
 * Categories: meridian-sections
 * Keywords: topics, speaking, tags
 * Description: An eyebrow label and the topics you are happy to speak about, as pills.
 *
 * @package Meridian
 */

$meridian_topics = array(
	__( 'Doing the basics well', 'meridian' ),
	__( 'Running a small practice', 'meridian' ),
	__( 'Planning that survives reality', 'meridian' ),
	__( 'Why community matters', 'meridian' ),
	__( 'Mentoring and growth', 'meridian' ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Topics I’m happy to speak on', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<?php
foreach ( $meridian_topics as $meridian_topic ) :
	?>
<!-- wp:paragraph {"className":"is-style-meridian-pill"} -->
<p class="is-style-meridian-pill"><?php echo esc_html( $meridian_topic ); ?></p>
<!-- /wp:paragraph -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
