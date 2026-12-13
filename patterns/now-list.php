<?php
/**
 * Title: Now: what I'm working on
 * Slug: meridian/now-list
 * Categories: meridian-sections
 * Keywords: now, current, focus, updates
 * Description: The few things you are focused on right now, each with a short note.
 *
 * @package Meridian
 */

$meridian_now = array(
	array(
		'title' => __( 'Organising a community event', 'meridian' ),
		'text'  => __( 'Logistics, speaker outreach and a hundred small calls. The closer it gets, the more it fills the calendar.', 'meridian' ),
	),
	array(
		'title' => __( 'A long-running client project', 'meridian' ),
		'text'  => __( 'Twelve months in. Quarterly reviews, steady improvements and the kind of slow, careful work that compounds.', 'meridian' ),
	),
	array(
		'title' => __( 'Writing more in public', 'meridian' ),
		'text'  => __( 'One practical post a month, drawn from real questions clients ask.', 'meridian' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Now', 'Block name', 'meridian' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|6"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-meridian-eyebrow"} -->
<p class="is-style-meridian-eyebrow"><?php esc_html_e( 'Working on', 'meridian' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The three things on my plate', 'meridian' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-meridian-rows","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-meridian-rows">
<?php
foreach ( $meridian_now as $meridian_item ) :
	?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"md"} -->
<h3 class="wp-block-heading has-md-font-size"><?php echo esc_html( $meridian_item['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $meridian_item['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
endforeach;
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
