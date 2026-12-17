<?php
/**
 * Title: Speaking topics
 * Slug: shaili/topics-tags
 * Categories: shaili-sections
 * Keywords: topics, speaking, tags
 * Description: An eyebrow label and the topics you are happy to speak about, as pills.
 *
 * @package Shaili
 */

$shaili_topics = array(
	__( 'Doing the basics well', 'shaili' ),
	__( 'Running a small practice', 'shaili' ),
	__( 'Planning that survives reality', 'shaili' ),
	__( 'Why community matters', 'shaili' ),
	__( 'Mentoring and growth', 'shaili' ),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Topics', 'Block name', 'shaili' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|4"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-shaili-eyebrow"} -->
<p class="is-style-shaili-eyebrow"><?php esc_html_e( 'Topics I’m happy to speak on', 'shaili' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<?php
foreach ( $shaili_topics as $shaili_topic ) :
	?>
<!-- wp:paragraph {"className":"is-style-shaili-pill"} -->
<p class="is-style-shaili-pill"><?php echo esc_html( $shaili_topic ); ?></p>
<!-- /wp:paragraph -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
